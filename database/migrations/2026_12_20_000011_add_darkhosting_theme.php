<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (DB::table('website_themes')->where('key', 'darkhosting')->exists()) {
            return;
        }

        $obsidian = DB::table('website_themes')->where('key', 'obsidian')->first();

        DB::table('website_themes')->insert([
            'key' => 'darkhosting',
            'name' => 'DarkHosting (template1)',
            'description' => 'Ultra-dark #020202 hosting template with #161616 cards, #BCC8DA slate highlights, and 22px pill radii (from znotes/template1.html).',
            'is_active' => false,
            'design_tokens' => json_encode([
                'bg_primary' => '#020202',
                'bg_secondary' => '#0E0F0F',
                'bg_card' => '#161616',
                'border_color' => '#262626',
                'text_primary' => '#CBD5E1',
                'text_muted' => '#71767D',
                'accent_primary' => '#0C1018',
                'accent_highlight' => '#BCC8DA',
                'button_radius' => '22px',
                'font_family' => 'Inter, system-ui, sans-serif',
            ]),
            'header_config' => $obsidian->header_config ?? json_encode([
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'Sign In',
                'register_label' => 'Get Started',
                'links' => [
                    ['label' => 'Overview', 'url' => '/store'],
                    ['label' => 'Plans', 'url' => '/store#plans'],
                    ['label' => 'Dashboard', 'url' => '/'],
                ],
            ]),
            'footer_config' => $obsidian->footer_config ?? json_encode([
                'tagline' => 'Host. Manage. Scale.',
                'copyright' => 'OBSIDRA.',
                'columns' => [],
            ]),
            'branding' => json_encode([
                'brand_name' => 'OBSIDRA',
                'logo_url' => null,
                'favicon_url' => '/favicons/favicon.ico',
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('website_themes')->where('key', 'darkhosting')->delete();
    }
};
