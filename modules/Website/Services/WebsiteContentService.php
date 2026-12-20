<?php

namespace PetroObsidra\Modules\Website\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Pterodactyl\Models\PetroObsidra\WebsitePage;
use Pterodactyl\Models\PetroObsidra\WebsiteSection;
use Pterodactyl\Models\PetroObsidra\WebsiteTheme;
use Pterodactyl\Models\User;
use RuntimeException;

class WebsiteContentService
{
    public function getActiveTheme(): WebsiteTheme
    {
        $active = WebsiteTheme::query()->where('is_active', true)->first();

        return $active ?? WebsiteTheme::query()->firstOrFail();
    }

    public function getThemeForUser(?User $user): WebsiteTheme
    {
        $key = $user?->selected_template_key;
        if (!empty($key)) {
            $dbTheme = WebsiteTheme::query()->where('key', $key)->first();
            if ($dbTheme !== null) {
                return $dbTheme;
            }

            $tpl = app(WebsiteTemplateRegistry::class)->find($key);
            if ($tpl !== null) {
                return new WebsiteTheme([
                    'key' => $tpl['key'],
                    'name' => $tpl['name'],
                    'description' => $tpl['description'],
                    'design_tokens' => $tpl['design_tokens'],
                    'header_config' => $tpl['header_config'],
                    'footer_config' => $tpl['footer_config'],
                    'branding' => ['brand_name' => 'OBSIDRA', 'logo_url' => null, 'favicon_url' => '/favicons/favicon.ico'],
                ]);
            }
        }

        return $this->getActiveTheme();
    }

    public function setThemeForUser(User $user, string $key): WebsiteTheme
    {
        $tpl = app(WebsiteTemplateRegistry::class)->find($key);
        $dbTheme = WebsiteTheme::query()->where('key', $key)->first();
        if ($tpl === null && $dbTheme === null) {
            throw new RuntimeException("Template [{$key}] is not available.");
        }

        $user->forceFill(['selected_template_key' => $key])->save();

        return $this->getThemeForUser($user->refresh());
    }

    public function getCustomerSelectableTemplates(): array
    {
        return array_map(fn ($t) => [
            'key' => $t['key'],
            'name' => $t['name'],
            'category' => $t['category'],
            'tagline' => $t['tagline'],
            'description' => $t['description'],
            'highlights' => $t['highlights'],
            'design_tokens' => $t['design_tokens'],
            'header_config' => $t['header_config'],
        ], app(WebsiteTemplateRegistry::class)->all());
    }

    public function toFrontendPayload(WebsiteTheme $theme): array
    {
        return [
            'key' => $theme->key,
            'name' => $theme->name,
            'design_tokens' => $theme->design_tokens ?? [],
            'header_config' => $theme->header_config ?? [],
            'footer_config' => $theme->footer_config ?? [],
            'branding' => $theme->branding ?? [],
        ];
    }

    public function activateTheme(string $key): WebsiteTheme
    {
        return DB::transaction(function () use ($key) {
            $theme = WebsiteTheme::query()->where('key', $key)->firstOrFail();
            WebsiteTheme::query()->update(['is_active' => false]);
            $theme->forceFill(['is_active' => true])->save();

            return $theme->refresh();
        });
    }

    public function updateTheme(WebsiteTheme $theme, array $data): WebsiteTheme
    {
        $theme->update([
            'design_tokens' => array_merge($theme->design_tokens ?? [], $data['design_tokens'] ?? []),
            'header_config' => array_merge($theme->header_config ?? [], $data['header_config'] ?? []),
            'footer_config' => array_merge($theme->footer_config ?? [], $data['footer_config'] ?? []),
            'branding' => array_merge($theme->branding ?? [], $data['branding'] ?? []),
        ]);

        return $theme->refresh();
    }

    public function getPageForRender(?string $slug = null, bool $previewDraft = false): ?array
    {
        $query = WebsitePage::query()->with('sections');
        if (!$previewDraft) {
            $query->where('is_published', true);
        }

        $page = ($slug === null || $slug === '' || $slug === 'home')
            ? $query->where('is_homepage', true)->first()
            : $query->where('slug', $slug)->first();

        if ($page === null) {
            return null;
        }

        $sections = $page->sections
            ->filter(fn (WebsiteSection $s) => $s->is_visible)
            ->map(function (WebsiteSection $s) use ($previewDraft) {
                $config = $previewDraft
                    ? $s->draft_config
                    : ($s->published_config ?? $s->draft_config);

                return [
                    'id' => $s->id,
                    'type' => $s->type,
                    'label' => $s->label,
                    'config' => $config ?? [],
                ];
            })
            ->values()
            ->all();

        return [
            'page' => $page,
            'sections' => $sections,
        ];
    }

    public function createPage(array $data): WebsitePage
    {
        return WebsitePage::create([
            'slug' => Str::slug($data['slug'] ?? $data['title']),
            'title' => $data['title'],
            'seo_title' => $data['seo_title'] ?? $data['title'],
            'seo_description' => $data['seo_description'] ?? null,
            'is_homepage' => false,
            'is_published' => (bool) ($data['is_published'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'published_at' => !empty($data['is_published']) ? now() : null,
        ]);
    }

    public function updatePage(WebsitePage $page, array $data): WebsitePage
    {
        $isPublished = array_key_exists('is_published', $data) ? (bool) $data['is_published'] : $page->is_published;

        $page->update([
            'slug' => $page->is_homepage ? $page->slug : Str::slug($data['slug'] ?? $page->slug),
            'title' => $data['title'] ?? $page->title,
            'seo_title' => $data['seo_title'] ?? $page->seo_title,
            'seo_description' => $data['seo_description'] ?? $page->seo_description,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($page->published_at ?? now()) : null,
        ]);

        return $page->refresh();
    }

    public function deletePage(WebsitePage $page): void
    {
        if ($page->is_homepage) {
            throw new RuntimeException('Cannot delete the homepage.');
        }

        $page->delete();
    }

    public function addSection(WebsitePage $page, string $type, ?string $label = null): WebsiteSection
    {
        $nextOrder = (int) $page->sections()->max('sort_order') + 1;
        $defaults = $this->defaultConfigForType($type);

        return WebsiteSection::create([
            'page_id' => $page->id,
            'type' => $type,
            'label' => $label ?: (WebsiteSection::TYPES[$type] ?? ucfirst($type)),
            'sort_order' => $nextOrder,
            'is_visible' => true,
            'draft_config' => $defaults,
            'published_config' => null,
        ]);
    }

    public function updateSectionDraft(
        WebsiteSection $section,
        array $config,
        ?bool $isVisible = null,
        ?string $label = null
    ): WebsiteSection {
        $section->forceFill([
            'draft_config' => $config,
            'is_visible' => $isVisible ?? $section->is_visible,
            'label' => $label ?? $section->label,
        ])->save();

        return $section->refresh();
    }

    public function reorderSections(WebsitePage $page, array $orderedIds): void
    {
        DB::transaction(function () use ($page, $orderedIds) {
            foreach (array_values($orderedIds) as $index => $sectionId) {
                WebsiteSection::query()
                    ->where('page_id', $page->id)
                    ->where('id', (int) $sectionId)
                    ->update(['sort_order' => $index + 1]);
            }
        });
    }

    public function publishPage(WebsitePage $page): WebsitePage
    {
        return DB::transaction(function () use ($page) {
            foreach ($page->sections as $section) {
                $section->forceFill(['published_config' => $section->draft_config])->save();
            }

            $page->forceFill([
                'is_published' => true,
                'published_at' => now(),
            ])->save();

            return $page->refresh();
        });
    }

    public function defaultConfigForType(string $type): array
    {
        return match ($type) {
            'hero' => [
                'eyebrow' => 'OBSIDRA INFRASTRUCTURE',
                'title' => 'Next-Gen Cloud & Game Hosting',
                'subtitle' => 'Deploy high-performance servers in seconds from one unified platform.',
                'cta_text' => 'View Plans',
                'cta_url' => '#plans',
                'secondary_text' => 'Open Panel',
                'secondary_url' => '/',
                'alignment' => 'center',
                'padding_y' => '80',
            ],
            'features' => [
                'eyebrow' => 'FEATURES',
                'title' => 'Engineered for reliability.',
                'items' => [
                    ['title' => 'NVMe Infrastructure', 'description' => 'Low-latency storage across all nodes.'],
                    ['title' => 'Automated Provisioning', 'description' => 'Instant server setup upon activation.'],
                    ['title' => 'Unified Control', 'description' => 'One account for website, billing, and panel.'],
                ],
            ],
            'plans' => [
                'eyebrow' => 'PRICING',
                'title' => 'Choose your plan.',
                'subtitle' => 'Real-time plans and pricing from our infrastructure catalog.',
                'category_slug' => '',
            ],
            'stats' => [
                'items' => [
                    ['value' => '99.99%', 'label' => 'Uptime'],
                    ['value' => '< 60s', 'label' => 'Provisioning'],
                    ['value' => '24/7', 'label' => 'Support'],
                ],
            ],
            'testimonials' => [
                'title' => 'Trusted by operators',
                'items' => [
                    ['quote' => 'Switching to OBSIDRA unified our storefront and server panel seamlessly.', 'author' => 'Alex R., Hosting Operator'],
                ],
            ],
            'faq' => [
                'title' => 'Frequently Asked Questions',
                'items' => [
                    ['question' => 'Can I upgrade my plan later?', 'answer' => 'Yes, plans can be upgraded from your customer dashboard.'],
                ],
            ],
            'cta' => [
                'title' => 'Launch with OBSIDRA today',
                'subtitle' => 'Create an account and deploy your first server.',
                'cta_text' => 'Get Started',
                'cta_url' => '/auth/register',
            ],
            'banner' => [
                'title' => 'Enterprise Infrastructure',
                'subtitle' => 'Dedicated capacity available on request.',
                'image_url' => '',
            ],
            'logo_cloud' => [
                'title' => 'POWERING INFRASTRUCTURE AT',
                'items' => ['AMD EPYC', 'CLOUDFLARE', 'NVME GEN4', 'ARISTA 100G'],
            ],
            'gallery' => [
                'title' => 'Infrastructure Showcase',
                'items' => [
                    ['caption' => 'Tier-III+ Datacenter Racks', 'image' => ''],
                    ['caption' => 'Real-time Telemetry Console', 'image' => ''],
                ],
            ],
            'contact' => [
                'eyebrow' => 'SUPPORT & SALES',
                'title' => 'Need Custom Infrastructure?',
                'subtitle' => 'Talk to our solutions engineers for custom clusters or enterprise SLAs.',
                'email' => 'sales@obsidra.fun',
            ],
            default => ['title' => ucfirst($type)],
        };
    }

    public function duplicateSection(WebsiteSection $section): WebsiteSection
    {
        $maxOrder = (int) WebsiteSection::query()->where('page_id', $section->page_id)->max('sort_order');

        return WebsiteSection::create([
            'page_id' => $section->page_id,
            'type' => $section->type,
            'label' => $section->label . ' (Copy)',
            'sort_order' => $maxOrder + 1,
            'is_visible' => $section->is_visible,
            'draft_config' => $section->draft_config,
            'published_config' => null,
        ]);
    }

    public function installTemplate(string $key, ?WebsitePage $page = null): WebsiteTheme
    {
        $template = app(WebsiteTemplateRegistry::class)->find($key);
        if ($template === null) {
            throw new RuntimeException("Template [{$key}] not found.");
        }

        return DB::transaction(function () use ($template, $page) {
            WebsiteTheme::query()->update(['is_active' => false]);

            $theme = WebsiteTheme::query()->updateOrCreate(
                ['key' => $template['key']],
                [
                    'name' => $template['name'],
                    'description' => $template['description'],
                    'is_active' => true,
                    'design_tokens' => $template['design_tokens'],
                    'header_config' => $template['header_config'],
                    'footer_config' => $template['footer_config'],
                    'branding' => [
                        'brand_name' => 'OBSIDRA',
                        'logo_url' => null,
                        'favicon_url' => '/favicons/favicon.ico',
                    ],
                ]
            );

            $targetPage = $page ?? WebsitePage::query()->where('is_homepage', true)->first();
            if ($targetPage !== null) {
                $targetPage->sections()->delete();
                foreach ($template['sections'] as $index => $sec) {
                    WebsiteSection::create([
                        'page_id' => $targetPage->id,
                        'type' => $sec['type'],
                        'label' => $sec['label'],
                        'sort_order' => $index + 1,
                        'is_visible' => true,
                        'draft_config' => $sec['config'],
                        'published_config' => $sec['config'],
                    ]);
                }
                $targetPage->forceFill(['is_published' => true, 'published_at' => now()])->save();
            }

            return $theme->refresh();
        });
    }
}
