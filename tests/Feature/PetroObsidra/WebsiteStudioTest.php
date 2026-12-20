<?php

namespace Pterodactyl\Tests\Feature\PetroObsidra;

use Pterodactyl\Models\PetroObsidra\PlanCategory;
use Pterodactyl\Models\PetroObsidra\ServicePlan;
use Pterodactyl\Models\PetroObsidra\WebsitePage;
use Pterodactyl\Models\PetroObsidra\WebsiteSection;
use Pterodactyl\Models\User;
use Pterodactyl\Tests\Integration\IntegrationTestCase;

class WebsiteStudioTest extends IntegrationTestCase
{
    public function testPublicStorefrontRendersLiveDbPlansWithoutApiKey(): void
    {
        $category = PlanCategory::query()->firstOrFail();
        ServicePlan::create([
            'category_id' => $category->id,
            'name' => 'Website Live VPS',
            'slug' => 'website-live-vps',
            'price_minor' => 2500,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'cpu_limit' => 200,
            'ram_limit_mb' => 4096,
            'storage_limit_mb' => 40960,
            'bandwidth_limit_mb' => 102400,
            'database_limit' => 2,
            'backup_limit' => 2,
            'server_limit' => 1,
            'allowed_gateways' => ['razorpay'],
            'visibility' => 'public',
            'is_active' => true,
        ]);

        $res = $this->get('/store')->assertOk();
        $res->assertSee('Host. Manage. Scale.');
        $res->assertSee('Website Live VPS');
        $res->assertSee('25.00 USD');
    }

    public function testUnifiedAuthRedirectsWorkFromStorefront(): void
    {
        $this->get('/store/login')->assertRedirect('/auth/login');
        $this->get('/store/register')->assertRedirect('/auth/register');

        // Guest deploy redirects to login; authenticated deploy redirects to /plans?select=
        $this->get('/store/deploy/starter-vps')->assertRedirect('/auth/login');

        $customer = User::factory()->create(['root_admin' => false]);
        $this->actingAs($customer)
            ->get('/store/deploy/starter-vps')
            ->assertRedirect('/plans?select=starter-vps');
    }

    public function testPaymentWebhooksRejectInvalidSignatures(): void
    {
        $this->postJson('/api/webhooks/razorpay', ['event' => 'payment.captured'])->assertStatus(401);
        $this->postJson('/api/webhooks/cashfree', ['type' => 'PAYMENT_SUCCESS_WEBHOOK'])->assertStatus(401);
    }

    public function testOidcRedirectGracefullyFallsBackWhenDisabled(): void
    {
        config()->set('petro_obsidra.oidc.enabled', false);
        $this->get('/auth/oidc/redirect')->assertRedirect('/auth/login');
    }

    public function testAdminCanUpdateThemeHeaderNavigationLinks(): void
    {
        $admin = User::factory()->create(['root_admin' => true]);
        $home = WebsitePage::query()->where('is_homepage', true)->firstOrFail();
        $theme = app(\PetroObsidra\Modules\Website\Services\WebsiteContentService::class)->getActiveTheme();

        $this->actingAs($admin)->patch(route('admin.website.themes.update', $theme->id), [
            'brand_name' => 'OBSIDRA',
            'bg_primary' => '#030305',
            'bg_secondary' => '#08080D',
            'bg_card' => '#0B0B12',
            'border_color' => '#242333',
            'text_primary' => '#F5F3FA',
            'text_muted' => '#92909F',
            'accent_primary' => '#7950D8',
            'accent_highlight' => '#A879FF',
            'button_radius' => '10px',
            'sticky' => 1,
            'show_login' => 1,
            'show_register' => 1,
            'header_links_text' => "Home | /store\nCustom Docs | /store/docs",
        ])->assertRedirect();

        $this->get('/store')->assertOk()->assertSee('Custom Docs');
    }

    public function testDraftChangesDoNotGoLiveUntilPublishedAndThemesSwitchCleanly(): void
    {
        if (!defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        $admin = User::factory()->create(['root_admin' => true]);
        $customer = User::factory()->create(['root_admin' => false]);

        // Non-admin cannot access Website Studio
        $this->actingAs($customer)->get(route('admin.website.index'))->assertForbidden();

        $home = WebsitePage::query()->where('is_homepage', true)->firstOrFail();
        $hero = WebsiteSection::query()->where('page_id', $home->id)->where('type', 'hero')->firstOrFail();

        // Save draft change
        $this->actingAs($admin)->patchJson(route('admin.website.sections.save', $hero->id), [
            'config' => array_merge($hero->draft_config, ['title' => 'Draft Hero Title']),
        ])->assertOk();

        // Public storefront still shows published title, while preview shows draft title
        $this->get('/store')->assertOk()->assertDontSee('Draft Hero Title');
        $this->actingAs($admin)->get(route('admin.website.preview', $home->id))
            ->assertOk()
            ->assertSee('Draft Hero Title');

        // Publish makes draft live
        $this->actingAs($admin)->postJson(route('admin.website.pages.publish', $home->id))->assertOk();
        $this->get('/store')->assertOk()->assertSee('Draft Hero Title');

        // Switch theme to Nebula
        $this->actingAs($admin)->post(route('admin.website.themes.activate', 'nebula'))->assertRedirect();
        $this->get('/store')->assertOk()->assertSee('#3B82F6');
    }

    public function testAdminCanViewWebhooksAndAuditLogsPage(): void
    {
        if (!defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        $admin = User::factory()->create(['root_admin' => true]);
        $customer = User::factory()->create(['root_admin' => false]);

        $this->actingAs($customer)->get(route('admin.website.logs'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.website.logs'))
            ->assertOk()
            ->assertSee('Recent Webhook Events')
            ->assertSee('Integration & Security Audit Logs');
    }

    public function testTemplateLibraryPreviewsAndInstallFlowWorksEndToEnd(): void
    {
        if (!defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        $admin = User::factory()->create(['root_admin' => true]);

        // Template Library lists all 6 distinct hosting categories
        $this->actingAs($admin)->get(route('admin.website.themes'))
            ->assertOk()
            ->assertSee('Cloud Hosting')
            ->assertSee('VPS Hosting')
            ->assertSee('Game Server Hosting')
            ->assertSee('Dedicated Server Hosting')
            ->assertSee('Web Hosting')
            ->assertSee('Technology / SaaS');

        // Preview all 6 templates via the shared rendering pipeline
        foreach (['cloud-hosting', 'vps-hosting', 'game-hosting', 'dedicated-hosting', 'web-hosting', 'tech-saas'] as $key) {
            $this->actingAs($admin)->get(route('admin.website.templates.preview', $key))->assertOk();
        }

        // Install Cloud Hosting (DarkHosting flagship)
        $this->actingAs($admin)->post(route('admin.website.themes.install', 'cloud-hosting'))->assertRedirect();
        $this->get('/store')->assertOk()->assertSee('Your cloud. Your infrastructure.')->assertSee('IN-DEL');

        // Edit installed hero section draft & publish it
        $home = WebsitePage::query()->where('is_homepage', true)->firstOrFail();
        $hero = WebsiteSection::query()->where('page_id', $home->id)->where('type', 'hero')->firstOrFail();

        $this->actingAs($admin)->patchJson(route('admin.website.sections.save', $hero->id), [
            'config' => array_merge($hero->draft_config, ['title' => 'Custom Cloud Cluster']),
        ])->assertOk();
        $this->actingAs($admin)->postJson(route('admin.website.pages.publish', $home->id))->assertOk();

        $this->get('/store')->assertOk()->assertSee('Custom Cloud Cluster');
    }

    public function testVisualEditorSupportsComponentAddDuplicateVariantAndResponsiveFlags(): void
    {
        if (!defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        $admin = User::factory()->create(['root_admin' => true]);
        $home = WebsitePage::query()->where('is_homepage', true)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.website.editor'))
            ->assertOk()
            ->assertSee('Layers')
            ->assertSee('+ Components')
            ->assertSee('Section Inspector');

        // Add a Logo Cloud component
        $addRes = $this->actingAs($admin)->postJson(route('admin.website.sections.add', $home->id), [
            'type' => 'logo_cloud',
        ])->assertCreated();
        $sectionId = $addRes->json('section.id');

        // Duplicate it
        $dupRes = $this->actingAs($admin)->postJson(route('admin.website.sections.duplicate', $sectionId))
            ->assertCreated();
        $dupId = $dupRes->json('section.id');

        // Save responsive hide_mobile flag on duplicate and publish
        $this->actingAs($admin)->patchJson(route('admin.website.sections.save', $dupId), [
            'config' => ['title' => 'Mobile Hidden Strip', 'items' => ['AMD EPYC'], 'hide_mobile' => true],
        ])->assertOk();
        $this->actingAs($admin)->postJson(route('admin.website.pages.publish', $home->id))->assertOk();

        $this->get('/store')->assertOk()->assertSee('Mobile Hidden Strip')->assertSee('ws-hide-mobile');
    }

    public function testPerTenantTemplateIsolationAndPersistenceAcrossPanelAndStorefront(): void
    {
        $tenantA = User::factory()->create(['root_admin' => false]);
        $tenantB = User::factory()->create(['root_admin' => false]);

        // Tenant A selects Game Hosting; Tenant B selects Web Hosting
        $this->actingAs($tenantA)->putJson('/api/client/theme', ['template_key' => 'game-hosting'])
            ->assertOk()
            ->assertJsonPath('active_theme.key', 'game-hosting');

        $this->actingAs($tenantB)->putJson('/api/client/theme', ['template_key' => 'web-hosting'])
            ->assertOk()
            ->assertJsonPath('active_theme.key', 'web-hosting');

        // Invalid template returns 422
        $this->actingAs($tenantA)->putJson('/api/client/theme', ['template_key' => 'nonexistent'])
            ->assertStatus(422);

        // Tenant A's panel wrapper, API, and storefront all reflect game-hosting (#05070B)
        $this->actingAs($tenantA, 'web')->getJson('/api/client/theme')->assertOk()->assertJsonPath('active_theme.key', 'game-hosting');
        $this->actingAs($tenantA, 'web')->get('/')->assertOk()->assertSee('--obs-bg-primary: #05070B');
        $this->actingAs($tenantA, 'web')->get('/store')->assertOk()->assertSee('--bg-primary: #05070B');

        app('auth')->forgetGuards();

        // Tenant B remains isolated on web-hosting (#F8FAFC)
        $this->actingAs($tenantB, 'web')->getJson('/api/client/theme')->assertOk()->assertJsonPath('active_theme.key', 'web-hosting');
        $this->actingAs($tenantB, 'web')->get('/')->assertOk()->assertSee('--obs-bg-primary: #F8FAFC');
        $this->actingAs($tenantB, 'web')->get('/store')->assertOk()->assertSee('--bg-primary: #F8FAFC');
    }
}
