<?php

namespace Pterodactyl\Http\Controllers\Website;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use PetroObsidra\Modules\Website\Services\WebsiteCatalogService;
use PetroObsidra\Modules\Website\Services\WebsiteContentService;
use Pterodactyl\Http\Controllers\Controller;

class WebsiteController extends Controller
{
    public function __construct(
        private WebsiteContentService $content,
        private WebsiteCatalogService $catalog
    ) {
    }

    public function show(Request $request, ?string $slug = null): View
    {
        $resolved = $this->content->getPageForRender($slug, false);
        if ($resolved === null) {
            abort(404);
        }

        $theme = $this->content->getThemeForUser(Auth::user());
        $categoryFilter = $request->query('category');
        $catalog = $this->catalog->getPublicCatalog(is_string($categoryFilter) ? $categoryFilter : null);

        $panelUrl = rtrim((string) config('petro_obsidra.website.panel_url'), '/');

        return view('website.page', [
            'theme' => $theme,
            'page' => $resolved['page'],
            'sections' => $resolved['sections'],
            'catalog' => $catalog,
            'panelUrl' => $panelUrl,
            'isPreview' => false,
            'isAuthenticated' => Auth::check(),
            'user' => Auth::user(),
        ]);
    }

    public function loginRedirect(): RedirectResponse
    {
        $panelUrl = rtrim((string) config('petro_obsidra.website.panel_url'), '/');
        if (Auth::check()) {
            return redirect()->to(($panelUrl ?: '') . '/');
        }

        return redirect()->to(($panelUrl ?: '') . '/auth/login');
    }

    public function registerRedirect(): RedirectResponse
    {
        $panelUrl = rtrim((string) config('petro_obsidra.website.panel_url'), '/');
        if (Auth::check()) {
            return redirect()->to(($panelUrl ?: '') . '/');
        }

        return redirect()->to(($panelUrl ?: '') . '/auth/register');
    }

    public function deploy(string $slug): RedirectResponse
    {
        $panelUrl = rtrim((string) config('petro_obsidra.website.panel_url'), '/');
        $target = ($panelUrl ?: '') . '/plans?select=' . urlencode($slug);

        if (!Auth::check()) {
            session()->put('url.intended', $target);

            return redirect()->to(($panelUrl ?: '') . '/auth/login');
        }

        return redirect()->to($target);
    }
}
