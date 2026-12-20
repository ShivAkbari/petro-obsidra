<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('website_themes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key', 64)->unique();
            $table->string('name', 120);
            $table->string('description', 500)->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->json('design_tokens');
            $table->json('header_config');
            $table->json('footer_config');
            $table->json('branding');
            $table->timestamps();
        });

        Schema::create('website_pages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug', 150)->unique();
            $table->string('title', 150);
            $table->string('seo_title', 200)->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->boolean('is_homepage')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('website_sections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('page_id');
            $table->string('type', 48)->index();
            $table->string('label', 120);
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_visible')->default(true);
            $table->json('draft_config');
            $table->json('published_config')->nullable();
            $table->timestamps();

            $table->foreign('page_id')
                ->references('id')
                ->on('website_pages')
                ->onDelete('cascade');
        });

        Schema::create('website_plan_display', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('plan_id')->unique();
            $table->boolean('show_on_website')->default(true)->index();
            $table->boolean('is_recommended')->default(false);
            $table->string('badge_text', 64)->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->timestamps();

            $table->foreign('plan_id')
                ->references('id')
                ->on('service_plans')
                ->onDelete('cascade');
        });

        $now = now();

        $defaultHeader = json_encode([
            'sticky' => true,
            'show_login' => true,
            'show_register' => true,
            'login_label' => 'Sign In',
            'register_label' => 'Get Started',
            'links' => [
                ['label' => 'Home', 'url' => '/store'],
                ['label' => 'Hosting Plans', 'url' => '#plans'],
                ['label' => 'Features', 'url' => '#features'],
                ['label' => 'FAQ', 'url' => '#faq'],
            ],
        ]);

        $defaultFooter = json_encode([
            'copyright' => 'OBSIDRA Infrastructure Platform. All rights reserved.',
            'tagline' => 'Host. Manage. Scale.',
            'columns' => [
                ['title' => 'Platform', 'links' => [['label' => 'Customer Panel', 'url' => '/'], ['label' => 'Plans', 'url' => '/plans']]],
                ['title' => 'Account', 'links' => [['label' => 'Sign In', 'url' => '/auth/login'], ['label' => 'Create Account', 'url' => '/auth/register']]],
            ],
        ]);

        $defaultBranding = json_encode([
            'brand_name' => 'OBSIDRA',
            'logo_url' => '',
            'favicon_url' => '/favicons/favicon.ico',
            'hero_bg_url' => '',
        ]);

        DB::table('website_themes')->insert([
            [
                'key' => 'obsidian',
                'name' => 'Obsidian',
                'description' => 'Default deep obsidian black theme with restrained violet accents.',
                'is_active' => true,
                'design_tokens' => json_encode([
                    'bg_primary' => '#030305',
                    'bg_secondary' => '#08080D',
                    'bg_card' => '#0B0B12',
                    'border_color' => '#242333',
                    'text_primary' => '#F5F3FA',
                    'text_muted' => '#92909F',
                    'accent_primary' => '#7950D8',
                    'accent_highlight' => '#A879FF',
                    'font_family' => 'Inter, system-ui, sans-serif',
                    'button_radius' => '10px',
                ]),
                'header_config' => $defaultHeader,
                'footer_config' => $defaultFooter,
                'branding' => $defaultBranding,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'nebula',
                'name' => 'Nebula',
                'description' => 'Futuristic dark theme with crisp cyan-indigo infrastructure accents.',
                'is_active' => false,
                'design_tokens' => json_encode([
                    'bg_primary' => '#04070F',
                    'bg_secondary' => '#080E1C',
                    'bg_card' => '#0C1426',
                    'border_color' => '#1B2845',
                    'text_primary' => '#F0F6FF',
                    'text_muted' => '#8FA3C7',
                    'accent_primary' => '#3B82F6',
                    'accent_highlight' => '#38BDF8',
                    'font_family' => 'Inter, system-ui, sans-serif',
                    'button_radius' => '9999px',
                ]),
                'header_config' => $defaultHeader,
                'footer_config' => $defaultFooter,
                'branding' => $defaultBranding,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'minimal',
                'name' => 'Minimal',
                'description' => 'Clean light theme with high-contrast slate typography.',
                'is_active' => false,
                'design_tokens' => json_encode([
                    'bg_primary' => '#F8FAFC',
                    'bg_secondary' => '#FFFFFF',
                    'bg_card' => '#FFFFFF',
                    'border_color' => '#E2E8F0',
                    'text_primary' => '#0F172A',
                    'text_muted' => '#475569',
                    'accent_primary' => '#4F46E5',
                    'accent_highlight' => '#6366F1',
                    'font_family' => 'Inter, system-ui, sans-serif',
                    'button_radius' => '8px',
                ]),
                'header_config' => $defaultHeader,
                'footer_config' => $defaultFooter,
                'branding' => $defaultBranding,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'gaming',
                'name' => 'Gaming',
                'description' => 'High-contrast dark gaming infrastructure theme with emerald accents.',
                'is_active' => false,
                'design_tokens' => json_encode([
                    'bg_primary' => '#050807',
                    'bg_secondary' => '#0A100E',
                    'bg_card' => '#0E1714',
                    'border_color' => '#1D332B',
                    'text_primary' => '#F2FBF7',
                    'text_muted' => '#8FB0A3',
                    'accent_primary' => '#10B981',
                    'accent_highlight' => '#42D6A0',
                    'font_family' => 'Inter, system-ui, sans-serif',
                    'button_radius' => '8px',
                ]),
                'header_config' => $defaultHeader,
                'footer_config' => $defaultFooter,
                'branding' => $defaultBranding,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $homePageId = DB::table('website_pages')->insertGetId([
            'slug' => 'home',
            'title' => 'Home',
            'seo_title' => 'OBSIDRA — Host. Manage. Scale.',
            'seo_description' => 'Unified obsidian infrastructure for game servers, VPS, and web hosting.',
            'is_homepage' => true,
            'is_published' => true,
            'sort_order' => 1,
            'published_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $sections = [
            [
                'type' => 'hero',
                'label' => 'Hero Banner',
                'sort_order' => 1,
                'config' => [
                    'eyebrow' => 'OBSIDRA INFRASTRUCTURE',
                    'title' => 'Host. Manage. Scale.',
                    'subtitle' => 'Unified obsidian control plane for Game Hosting, VPS, Web Hosting, and automated provisioning.',
                    'cta_text' => 'Explore Plans',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Open Panel',
                    'secondary_url' => '/',
                    'alignment' => 'center',
                    'padding_y' => '88',
                ],
            ],
            [
                'type' => 'stats',
                'label' => 'Infrastructure Stats',
                'sort_order' => 2,
                'config' => [
                    'items' => [
                        ['value' => '99.99%', 'label' => 'Uptime SLA'],
                        ['value' => 'NVMe', 'label' => 'Enterprise Storage'],
                        ['value' => '< 60s', 'label' => 'Automated Provisioning'],
                        ['value' => '24/7', 'label' => 'DDoS Mitigation'],
                    ],
                ],
            ],
            [
                'type' => 'features',
                'label' => 'Platform Features',
                'sort_order' => 3,
                'config' => [
                    'eyebrow' => 'CAPABILITIES',
                    'title' => 'Built for serious hosting operators.',
                    'items' => [
                        ['title' => 'Instant Provisioning', 'description' => 'Plans activate directly into your panel with allocated CPU, RAM, and NVMe storage.'],
                        ['title' => 'Unified Account', 'description' => 'One customer session across the public storefront, billing, and control panel.'],
                        ['title' => 'Razorpay & Cashfree', 'description' => 'Encrypted payment gateway checkout with server-side signature verification.'],
                    ],
                ],
            ],
            [
                'type' => 'plans',
                'label' => 'Live Hosting Plans',
                'sort_order' => 4,
                'config' => [
                    'eyebrow' => 'PRICING',
                    'title' => 'Transparent infrastructure pricing.',
                    'subtitle' => 'Live plans pulled directly from the OBSIDRA backend.',
                    'category_slug' => '',
                ],
            ],
            [
                'type' => 'faq',
                'label' => 'Frequently Asked Questions',
                'sort_order' => 5,
                'config' => [
                    'title' => 'Frequently Asked Questions',
                    'items' => [
                        ['question' => 'How fast is server activation?', 'answer' => 'Servers and plan entitlements are provisioned immediately upon payment confirmation.'],
                        ['question' => 'Do I need separate accounts for billing and panel?', 'answer' => 'No. OBSIDRA uses one unified customer account and session.'],
                    ],
                ],
            ],
            [
                'type' => 'cta',
                'label' => 'Bottom Call to Action',
                'sort_order' => 6,
                'config' => [
                    'title' => 'Ready to deploy your infrastructure?',
                    'subtitle' => 'Create an account in seconds and launch your first server.',
                    'cta_text' => 'Get Started',
                    'cta_url' => '/auth/register',
                ],
            ],
        ];

        foreach ($sections as $sec) {
            $json = json_encode($sec['config']);
            DB::table('website_sections')->insert([
                'page_id' => $homePageId,
                'type' => $sec['type'],
                'label' => $sec['label'],
                'sort_order' => $sec['sort_order'],
                'is_visible' => true,
                'draft_config' => $json,
                'published_config' => $json,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('website_plan_display');
        Schema::dropIfExists('website_sections');
        Schema::dropIfExists('website_pages');
        Schema::dropIfExists('website_themes');
    }
};
