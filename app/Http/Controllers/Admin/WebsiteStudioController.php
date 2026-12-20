<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PetroObsidra\Modules\Website\Services\WebsiteCatalogService;
use PetroObsidra\Modules\Website\Services\WebsiteContentService;
use PetroObsidra\Modules\Website\Services\WebsiteTemplateRegistry;
use Prologue\Alerts\Facades\Alert;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\PetroObsidra\IntegrationAuditLog;
use Pterodactyl\Models\PetroObsidra\WebhookEvent;
use Pterodactyl\Models\PetroObsidra\WebsitePage;
use Pterodactyl\Models\PetroObsidra\WebsiteSection;
use Pterodactyl\Models\PetroObsidra\WebsiteTheme;
use Throwable;

class WebsiteStudioController extends Controller
{
    public function __construct(
        private WebsiteContentService $content,
        private WebsiteCatalogService $catalog
    ) {
    }

    public function index(): View
    {
        return view('admin.website.index', [
            'pages' => WebsitePage::query()->withCount('sections')->orderBy('sort_order')->orderBy('id')->get(),
            'activeTheme' => $this->content->getActiveTheme(),
            'themes' => WebsiteTheme::query()->orderBy('id')->get(),
            'planRows' => $this->catalog->getAdminPlanDisplayRows(),
        ]);
    }

    public function themes(WebsiteTemplateRegistry $registry): View
    {
        return view('admin.website.themes', [
            'templates' => $registry->all(),
            'themes' => WebsiteTheme::query()->orderBy('id')->get(),
            'activeTheme' => $this->content->getActiveTheme(),
        ]);
    }

    public function previewTemplate(string $key, WebsiteTemplateRegistry $registry): View
    {
        $tpl = $registry->find($key);
        if ($tpl === null) {
            abort(404);
        }

        $theme = new WebsiteTheme([
            'key' => $tpl['key'],
            'name' => $tpl['name'],
            'design_tokens' => $tpl['design_tokens'],
            'header_config' => $tpl['header_config'],
            'footer_config' => $tpl['footer_config'],
            'branding' => ['brand_name' => 'OBSIDRA', 'logo_url' => null, 'favicon_url' => '/favicons/favicon.ico'],
        ]);

        $page = new WebsitePage([
            'title' => $tpl['name'],
            'seo_title' => $tpl['name'],
            'seo_description' => $tpl['description'],
        ]);

        $sections = array_map(fn ($s, $idx) => [
            'id' => $idx + 1,
            'type' => $s['type'],
            'label' => $s['label'],
            'config' => $s['config'],
        ], $tpl['sections'], array_keys($tpl['sections']));

        $panelUrl = rtrim((string) config('petro_obsidra.website.panel_url'), '/');

        return view('website.page', [
            'theme' => $theme,
            'page' => $page,
            'sections' => $sections,
            'catalog' => $this->catalog->getPublicCatalog(null),
            'panelUrl' => $panelUrl,
            'isPreview' => true,
            'isAuthenticated' => Auth::check(),
            'user' => Auth::user(),
        ]);
    }

    public function installTemplate(string $key): RedirectResponse
    {
        $theme = $this->content->installTemplate($key);
        Alert::success("Installed template [{$theme->name}] onto your website.")->flash();

        return redirect()->route('admin.website.themes');
    }

    public function activateTheme(string $key): RedirectResponse
    {
        $theme = $this->content->activateTheme($key);
        Alert::success("Website theme switched to [{$theme->name}].")->flash();

        return redirect()->route('admin.website.themes');
    }

    public function updateTheme(Request $request, WebsiteTheme $theme): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:80',
            'logo_url' => 'nullable|string|max:512',
            'favicon_url' => 'nullable|string|max:512',
            'bg_primary' => 'required|string|max:32',
            'bg_secondary' => 'required|string|max:32',
            'bg_card' => 'required|string|max:32',
            'border_color' => 'required|string|max:32',
            'text_primary' => 'required|string|max:32',
            'text_muted' => 'required|string|max:32',
            'accent_primary' => 'required|string|max:32',
            'accent_highlight' => 'required|string|max:32',
            'button_radius' => 'required|string|max:16',
            'sticky' => 'sometimes|boolean',
            'show_login' => 'sometimes|boolean',
            'show_register' => 'sometimes|boolean',
            'login_label' => 'nullable|string|max:40',
            'register_label' => 'nullable|string|max:40',
            'header_links_text' => 'nullable|string|max:3000',
            'footer_tagline' => 'nullable|string|max:150',
            'footer_copyright' => 'nullable|string|max:200',
        ]);

        $links = $theme->header_config['links'] ?? [];
        if (array_key_exists('header_links_text', $validated)) {
            $lines = preg_split('/\r\n|\r|\n/', (string) ($validated['header_links_text'] ?? '')) ?: [];
            $parsedLinks = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || !str_contains($line, '|')) {
                    continue;
                }
                [$label, $url] = array_map('trim', explode('|', $line, 2));
                if ($label !== '' && $url !== '') {
                    $parsedLinks[] = ['label' => $label, 'url' => $url];
                }
            }
            $links = $parsedLinks;
        }

        $this->content->updateTheme($theme, [
            'branding' => [
                'brand_name' => $validated['brand_name'],
                'logo_url' => $validated['logo_url'] ?? '',
                'favicon_url' => $validated['favicon_url'] ?? '/favicons/favicon.ico',
            ],
            'design_tokens' => [
                'bg_primary' => $validated['bg_primary'],
                'bg_secondary' => $validated['bg_secondary'],
                'bg_card' => $validated['bg_card'],
                'border_color' => $validated['border_color'],
                'text_primary' => $validated['text_primary'],
                'text_muted' => $validated['text_muted'],
                'accent_primary' => $validated['accent_primary'],
                'accent_highlight' => $validated['accent_highlight'],
                'button_radius' => $validated['button_radius'],
            ],
            'header_config' => [
                'sticky' => (bool) ($validated['sticky'] ?? false),
                'show_login' => (bool) ($validated['show_login'] ?? false),
                'show_register' => (bool) ($validated['show_register'] ?? false),
                'login_label' => ($validated['login_label'] ?? null) ?: 'Sign In',
                'register_label' => ($validated['register_label'] ?? null) ?: 'Get Started',
                'links' => $links,
            ],
            'footer_config' => [
                'tagline' => $validated['footer_tagline'] ?? 'Host. Manage. Scale.',
                'copyright' => $validated['footer_copyright'] ?? 'OBSIDRA Infrastructure Platform.',
            ],
        ]);

        Alert::success("Theme [{$theme->name}] updated.")->flash();

        return redirect()->route('admin.website.themes');
    }

    public function storePage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150|unique:website_pages,slug',
            'seo_title' => 'nullable|string|max:200',
            'seo_description' => 'nullable|string|max:500',
            'is_published' => 'sometimes|boolean',
        ]);

        $page = $this->content->createPage($validated);
        Alert::success("Page [{$page->title}] created.")->flash();

        return redirect()->route('admin.website.editor', ['page_id' => $page->id]);
    }

    public function updatePage(Request $request, WebsitePage $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'slug' => ['nullable', 'string', 'max:150', Rule::unique('website_pages', 'slug')->ignore($page->id)],
            'seo_title' => 'nullable|string|max:200',
            'seo_description' => 'nullable|string|max:500',
            'is_published' => 'sometimes|boolean',
        ]);

        $this->content->updatePage($page, $validated);
        Alert::success("Page [{$page->title}] updated.")->flash();

        return redirect()->route('admin.website.index');
    }

    public function deletePage(WebsitePage $page): RedirectResponse
    {
        try {
            $title = $page->title;
            $this->content->deletePage($page);
            Alert::success("Page [{$title}] deleted.")->flash();
        } catch (Throwable $e) {
            Alert::danger($e->getMessage())->flash();
        }

        return redirect()->route('admin.website.index');
    }

    public function updatePlanDisplay(Request $request, int $planId): RedirectResponse
    {
        $validated = $request->validate([
            'show_on_website' => 'sometimes|boolean',
            'is_recommended' => 'sometimes|boolean',
            'badge_text' => 'nullable|string|max:64',
            'display_order' => 'required|integer|min:0',
        ]);

        $this->catalog->updatePlanDisplay($planId, $validated);
        Alert::success('Website plan visibility updated.')->flash();

        return redirect()->route('admin.website.index');
    }

    public function editor(Request $request): View
    {
        $pages = WebsitePage::query()->with('sections')->orderBy('sort_order')->orderBy('id')->get();
        $selectedPageId = (int) $request->query('page_id', 0);
        $currentPage = $selectedPageId > 0
            ? ($pages->firstWhere('id', $selectedPageId) ?? $pages->first())
            : ($pages->firstWhere('is_homepage', true) ?? $pages->first());

        return view('admin.website.editor', [
            'pages' => $pages,
            'currentPage' => $currentPage,
            'sectionTypes' => WebsiteSection::TYPES,
            'activeTheme' => $this->content->getActiveTheme(),
        ]);
    }

    public function preview(WebsitePage $page): View
    {
        $resolved = $this->content->getPageForRender($page->slug, true);

        return view('website.page', [
            'theme' => $this->content->getActiveTheme(),
            'page' => $resolved['page'] ?? $page,
            'sections' => $resolved['sections'] ?? [],
            'catalog' => $this->catalog->getPublicCatalog(),
            'panelUrl' => '',
            'isPreview' => true,
            'isAuthenticated' => Auth::check(),
            'user' => Auth::user(),
        ]);
    }

    public function addSection(Request $request, WebsitePage $page): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(WebsiteSection::TYPES))],
            'label' => 'nullable|string|max:120',
        ]);

        $section = $this->content->addSection($page, $validated['type'], $validated['label'] ?? null);

        return response()->json(['section' => $section], 201);
    }

    public function saveSectionDraft(Request $request, WebsiteSection $section): JsonResponse
    {
        $validated = $request->validate([
            'config' => 'required|array',
            'is_visible' => 'sometimes|boolean',
            'label' => 'nullable|string|max:120',
        ]);

        $updated = $this->content->updateSectionDraft(
            $section,
            $validated['config'],
            $validated['is_visible'] ?? null,
            $validated['label'] ?? null
        );

        return response()->json(['section' => $updated]);
    }

    public function reorderSections(Request $request, WebsitePage $page): JsonResponse
    {
        $validated = $request->validate([
            'order' => 'required|array|min:1',
            'order.*' => 'integer',
        ]);

        $this->content->reorderSections($page, $validated['order']);

        return response()->json(['status' => 'ok']);
    }

    public function deleteSection(WebsiteSection $section): JsonResponse
    {
        $section->delete();

        return response()->json(['status' => 'deleted']);
    }

    public function duplicateSection(WebsiteSection $section): JsonResponse
    {
        $copy = $this->content->duplicateSection($section);

        return response()->json(['section' => $copy], 201);
    }

    public function uploadMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|image|max:4096',
        ]);

        $file = $request->file('file');
        $dir = public_path('uploads/website');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = uniqid('obsidra_', true) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return response()->json([
            'url' => '/uploads/website/' . $filename,
        ]);
    }

    public function publishPage(WebsitePage $page): JsonResponse
    {
        $published = $this->content->publishPage($page->load('sections'));

        return response()->json([
            'status' => 'published',
            'published_at' => optional($published->published_at)->toIso8601String(),
        ]);
    }

    public function logs(): View
    {
        return view('admin.website.logs', [
            'webhooks' => WebhookEvent::query()->orderByDesc('id')->limit(30)->get(),
            'audits' => IntegrationAuditLog::query()->orderByDesc('id')->limit(40)->get(),
        ]);
    }
}
