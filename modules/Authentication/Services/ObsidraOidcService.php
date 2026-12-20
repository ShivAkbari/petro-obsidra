<?php

namespace PetroObsidra\Modules\Authentication\Services;

use GuzzleHttp\ClientInterface;
use Illuminate\Support\Facades\Cache;
use Lcobucci\JWT\Encoding\JoseEncoder;
use Lcobucci\JWT\Token\Parser;
use Lcobucci\JWT\UnencryptedToken;
use PetroObsidra\Modules\Authentication\Contracts\OidcProviderInterface;
use RuntimeException;

class ObsidraOidcService implements OidcProviderInterface
{
    public function __construct(private ClientInterface $http)
    {
    }

    public function isConfigured(): bool
    {
        $cfg = config('petro_obsidra.oidc', []);

        return (bool) ($cfg['enabled'] ?? false)
            && !empty($cfg['issuer'])
            && !empty($cfg['client_id'])
            && !empty($cfg['client_secret'])
            && !empty($cfg['redirect_uri']);
    }

    public function getAuthorizationUrl(string $state, string $nonce): string
    {
        $this->assertConfigured();
        $discovery = $this->getDiscoveryDocument();
        $authEndpoint = $discovery['authorization_endpoint'] ?? null;
        if (empty($authEndpoint)) {
            throw new RuntimeException('OIDC discovery document missing authorization_endpoint.');
        }

        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => config('petro_obsidra.oidc.client_id'),
            'redirect_uri' => config('petro_obsidra.oidc.redirect_uri'),
            'scope' => implode(' ', config('petro_obsidra.oidc.scopes', ['openid', 'profile', 'email'])),
            'state' => $state,
            'nonce' => $nonce,
        ]);

        return $authEndpoint . (str_contains($authEndpoint, '?') ? '&' : '?') . $query;
    }

    public function exchangeCodeForClaims(string $code, string $expectedNonce): array
    {
        $this->assertConfigured();
        $discovery = $this->getDiscoveryDocument();
        $tokenEndpoint = $discovery['token_endpoint'] ?? null;
        if (empty($tokenEndpoint)) {
            throw new RuntimeException('OIDC discovery document missing token_endpoint.');
        }

        $response = $this->http->request('POST', $tokenEndpoint, [
            'form_params' => [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => config('petro_obsidra.oidc.redirect_uri'),
                'client_id' => config('petro_obsidra.oidc.client_id'),
                'client_secret' => config('petro_obsidra.oidc.client_secret'),
            ],
            'timeout' => 15,
        ]);

        $payload = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $idToken = $payload['id_token'] ?? null;
        if (empty($idToken)) {
            throw new RuntimeException('OIDC token response did not include an id_token.');
        }

        return $this->parseAndValidateIdToken($idToken, $expectedNonce);
    }

    public function parseAndValidateIdToken(string $jwt, string $expectedNonce): array
    {
        $parser = new Parser(new JoseEncoder());
        $token = $parser->parse($jwt);
        if (!$token instanceof UnencryptedToken) {
            throw new RuntimeException('Unsupported OIDC token format.');
        }

        $claims = $token->claims();
        $expectedIssuer = rtrim((string) config('petro_obsidra.oidc.issuer'), '/');
        $actualIssuer = rtrim((string) $claims->get('iss', ''), '/');
        if ($actualIssuer !== $expectedIssuer) {
            throw new RuntimeException('OIDC issuer mismatch.');
        }

        $aud = $claims->get('aud');
        $clientId = (string) config('petro_obsidra.oidc.client_id');
        $audList = is_array($aud) ? $aud : [$aud];
        if (!in_array($clientId, $audList, true)) {
            throw new RuntimeException('OIDC audience mismatch.');
        }

        $nonce = (string) $claims->get('nonce', '');
        if (!hash_equals($expectedNonce, $nonce)) {
            throw new RuntimeException('OIDC nonce mismatch.');
        }

        $exp = $claims->get('exp');
        if ($exp instanceof \DateTimeInterface && $exp->getTimestamp() < time()) {
            throw new RuntimeException('OIDC id_token has expired.');
        }

        $sub = (string) $claims->get('sub', '');
        if ($sub === '') {
            throw new RuntimeException('OIDC id_token missing subject (sub).');
        }

        return [
            'sub' => $sub,
            'iss' => $actualIssuer,
            'email' => $claims->get('email'),
            'name' => $claims->get('name'),
            'obsidra_user_id' => $claims->get('obsidra_user_id') ?? $sub,
            'tenant_id' => $claims->get('tenant_id'),
        ];
    }

    private function getDiscoveryDocument(): array
    {
        $issuer = rtrim((string) config('petro_obsidra.oidc.issuer'), '/');
        $cacheKey = 'petro:oidc:discovery:' . sha1($issuer);

        return Cache::remember($cacheKey, 3600, function () use ($issuer) {
            $res = $this->http->request('GET', $issuer . '/.well-known/openid-configuration', ['timeout' => 10]);

            return json_decode((string) $res->getBody(), true, 512, JSON_THROW_ON_ERROR);
        });
    }

    private function assertConfigured(): void
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('OBSIDRA OIDC is not configured or is disabled.');
        }
    }
}
