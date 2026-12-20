<?php

namespace Pterodactyl\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PetroObsidra\Modules\Authentication\Contracts\OidcProviderInterface;
use PetroObsidra\Modules\Authentication\Services\IdentityMappingService;
use Pterodactyl\Http\Controllers\Controller;
use RuntimeException;
use Throwable;

class OidcController extends Controller
{
    public function __construct(
        private OidcProviderInterface $oidc,
        private IdentityMappingService $identityMapping
    ) {
    }

    public function redirect(Request $request): RedirectResponse
    {
        if (!$this->oidc->isConfigured()) {
            return redirect()->route('auth.login')->withErrors([
                'oidc' => 'OBSIDRA OIDC single sign-on is not enabled.',
            ]);
        }

        $state = Str::random(40);
        $nonce = Str::random(40);
        $request->session()->put('petro_oidc_state', $state);
        $request->session()->put('petro_oidc_nonce', $nonce);

        return redirect()->away($this->oidc->getAuthorizationUrl($state, $nonce));
    }

    public function callback(Request $request): RedirectResponse
    {
        if (!$this->oidc->isConfigured()) {
            return redirect()->route('auth.login');
        }

        $expectedState = (string) $request->session()->pull('petro_oidc_state', '');
        $expectedNonce = (string) $request->session()->pull('petro_oidc_nonce', '');
        $providedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || !hash_equals($expectedState, $providedState) || $code === '') {
            return redirect()->route('auth.login')->withErrors([
                'oidc' => 'Invalid or expired OIDC state.',
            ]);
        }

        try {
            $claims = $this->oidc->exchangeCodeForClaims($code, $expectedNonce);
            $user = $this->identityMapping->findActiveUserByOidc($claims['iss'], $claims['sub']);

            if ($user === null) {
                throw new RuntimeException('No linked Petro-OBSIDRA account found for this OBSIDRA identity.');
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended('/');
        } catch (Throwable $e) {
            return redirect()->route('auth.login')->withErrors([
                'oidc' => $e->getMessage(),
            ]);
        }
    }
}
