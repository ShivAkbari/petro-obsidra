<?php

namespace PetroObsidra\Modules\Website\Services;

class WebsiteTemplateRegistry
{
    /**
     * Return all 6 distinct hosting templates with their layout, typography,
     * design tokens, navigation, and editable default sections.
     */
    public function all(): array
    {
        return [
            $this->cloudHosting(),
            $this->vpsHosting(),
            $this->gameHosting(),
            $this->dedicatedHosting(),
            $this->webHosting(),
            $this->techSaas(),
        ];
    }

    public function find(string $key): ?array
    {
        foreach ($this->all() as $template) {
            if ($template['key'] === $key) {
                return $template;
            }
        }

        return null;
    }

    private function cloudHosting(): array
    {
        return [
            'key' => 'cloud-hosting',
            'name' => 'Cloud Hosting — DarkHosting',
            'category' => 'Cloud Hosting',
            'tagline' => 'Ultra-dark #020202 flagship inspired by template1.html with pill navbar and telemetry hero.',
            'description' => 'Built for multi-region cloud platforms. Features a floating pill navigation bar, cluster telemetry showcase hero, partner logo strip, live plan cards, bento infrastructure modules, and a split CTA.',
            'highlights' => ['Pill Navbar + Region Badge', 'Telemetry Showcase Hero', 'Bento Infrastructure Grid', 'Two-Column FAQ'],
            'design_tokens' => [
                'bg_primary' => '#020202',
                'bg_secondary' => '#0E0F0F',
                'bg_card' => '#161616',
                'border_color' => '#262626',
                'text_primary' => '#CBD5E1',
                'text_muted' => '#71767D',
                'accent_primary' => '#334155',
                'accent_highlight' => '#BCC8DA',
                'button_radius' => '22px',
                'card_radius' => '22px',
                'font_family' => 'Inter, system-ui, sans-serif',
                'heading_font' => 'Inter, system-ui, sans-serif',
                'bg_treatment' => 'radial',
            ],
            'header_config' => [
                'nav_style' => 'pill',
                'region_badge' => 'IN-DEL · BOM',
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'Sign In',
                'register_label' => 'Deploy Cloud',
                'links' => [
                    ['label' => 'Overview', 'url' => '/store'],
                    ['label' => 'Plans', 'url' => '/store#plans'],
                    ['label' => 'Infrastructure', 'url' => '/store#features'],
                    ['label' => 'FAQ', 'url' => '/store#faq'],
                ],
            ],
            'footer_config' => [
                'tagline' => 'High-availability cloud infrastructure engineered for speed.',
                'copyright' => 'OBSIDRA Cloud.',
                'columns' => [
                    ['title' => 'Cloud', 'links' => [['label' => 'Plans', 'url' => '#plans'], ['label' => 'Infrastructure', 'url' => '#features']]],
                    ['title' => 'Account', 'links' => [['label' => 'Console', 'url' => '/'], ['label' => 'Sign In', 'url' => '/auth/login']]],
                ],
            ],
            'sections' => [
                ['type' => 'hero', 'label' => 'Cloud Telemetry Hero', 'config' => [
                    'variant' => 'showcase_pill',
                    'eyebrow' => 'CLOUD INFRASTRUCTURE · MULTI-REGION',
                    'badge_right' => '99.99% UPTIME SLA',
                    'title' => 'Your cloud. Your infrastructure.',
                    'subtitle' => 'Deploy isolated compute, NVMe block storage, and edge-protected workloads in under 30 seconds.',
                    'cta_text' => 'Explore Cloud Plans',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Open Control Panel',
                    'secondary_url' => '/',
                ]],
                ['type' => 'logo_cloud', 'label' => 'Network Partners', 'config' => [
                    'title' => 'BACKED BY TIER-1 TRANSIT & HARDWARE',
                    'items' => ['AMD EPYC', 'CLOUDFLARE', 'NVME GEN4', 'ARISTA 100G', 'EQUINIX'],
                ]],
                ['type' => 'plans', 'label' => 'Cloud Pricing', 'config' => [
                    'variant' => 'cards',
                    'eyebrow' => 'TRANSPARENT PRICING',
                    'title' => 'Cloud Instances',
                    'subtitle' => 'Live plans synced directly from your OBSIDRA billing catalog.',
                ]],
                ['type' => 'features', 'label' => 'Architecture Bento', 'config' => [
                    'variant' => 'bento',
                    'eyebrow' => 'BUILT TO SCALE',
                    'title' => 'Engineered for zero-downtime workloads',
                    'items' => [
                        ['title' => 'NVMe RAID-10 Storage', 'description' => 'Up to 7,200 MB/s read throughput with automated off-site snapshots.'],
                        ['title' => '4.8 Tbps DDoS Shield', 'description' => 'Inline L3/L4/L7 mitigation with zero added latency on clean traffic.'],
                        ['title' => 'Instant Provisioning', 'description' => 'Automated placement across healthy nodes in seconds.'],
                    ],
                ]],
                ['type' => 'faq', 'label' => 'Cloud FAQ', 'config' => [
                    'variant' => 'two_column',
                    'title' => 'Common Questions',
                    'items' => [
                        ['q' => 'How fast are instances provisioned?', 'a' => 'Confirmed orders trigger automated provisioning in under 30 seconds.'],
                        ['q' => 'Can I upgrade resources later?', 'a' => 'Yes, scale CPU, RAM, and NVMe storage anytime from your panel.'],
                    ],
                ]],
                ['type' => 'cta', 'label' => 'Deploy CTA', 'config' => [
                    'variant' => 'split_card',
                    'title' => 'Ready to launch your cluster?',
                    'subtitle' => 'Start with a verified plan and manage everything from one control plane.',
                    'cta_text' => 'Get Started',
                    'cta_url' => '#plans',
                ]],
            ],
        ];
    }

    private function vpsHosting(): array
    {
        return [
            'key' => 'vps-hosting',
            'name' => 'VPS Hosting — Compute Matrix',
            'category' => 'VPS Hosting',
            'tagline' => 'Developer-first KVM VPS layout with live terminal hero and comparison table pricing.',
            'description' => 'Tailored for virtual private servers and developers. Combines a split CLI terminal hero, left-bordered metric strip, dense comparison table pricing, and numbered hardware spec rows.',
            'highlights' => ['Split CLI Terminal Hero', 'Comparison Table Pricing', 'Numbered Spec List', 'Grid Background'],
            'design_tokens' => [
                'bg_primary' => '#030305',
                'bg_secondary' => '#08080D',
                'bg_card' => '#0B0B12',
                'border_color' => '#242333',
                'text_primary' => '#F5F3FA',
                'text_muted' => '#92909F',
                'accent_primary' => '#7950D8',
                'accent_highlight' => '#A879FF',
                'button_radius' => '10px',
                'card_radius' => '12px',
                'font_family' => 'Inter, system-ui, sans-serif',
                'heading_font' => 'Inter, system-ui, sans-serif',
                'bg_treatment' => 'grid',
            ],
            'header_config' => [
                'nav_style' => 'classic',
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'Console',
                'register_label' => 'Launch VPS',
                'links' => [
                    ['label' => 'Compute', 'url' => '#plans'],
                    ['label' => 'Specs', 'url' => '#features'],
                    ['label' => 'Reviews', 'url' => '#testimonials'],
                ],
            ],
            'footer_config' => [
                'tagline' => 'KVM Virtual Private Servers with root access and NVMe.',
                'copyright' => 'OBSIDRA Compute.',
                'columns' => [],
            ],
            'sections' => [
                ['type' => 'hero', 'label' => 'Terminal Split Hero', 'config' => [
                    'variant' => 'split_terminal',
                    'eyebrow' => 'KVM VIRTUAL PRIVATE SERVERS',
                    'title' => 'Raw EPYC compute. Zero noisy neighbors.',
                    'subtitle' => 'Dedicated vCPU cores, full root SSH, custom ISOs, and BGP-routed IPv4/IPv6.',
                    'cta_text' => 'Compare VPS Plans',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Client Area',
                    'secondary_url' => '/',
                ]],
                ['type' => 'stats', 'label' => 'Benchmark Strip', 'config' => [
                    'variant' => 'strip',
                    'items' => [
                        ['value' => '4.1 GHz', 'label' => 'Boost Clock'],
                        ['value' => '18.4s', 'label' => 'Avg Boot Time'],
                        ['value' => '10 Gbps', 'label' => 'Port Speed'],
                        ['value' => '99.99%', 'label' => 'Network SLA'],
                    ],
                ]],
                ['type' => 'plans', 'label' => 'VPS Comparison Table', 'config' => [
                    'variant' => 'comparison_table',
                    'eyebrow' => 'COMPUTE TIERS',
                    'title' => 'KVM VPS Specifications',
                    'subtitle' => 'Select your instance size and deploy immediately.',
                ]],
                ['type' => 'features', 'label' => 'Hardware Spec List', 'config' => [
                    'variant' => 'list_specs',
                    'eyebrow' => 'INFRASTRUCTURE STACK',
                    'title' => 'Every VPS includes',
                    'items' => [
                        ['title' => 'Full Root & VNC Console', 'description' => 'Browser-based noVNC emergency console and SSH key injection.'],
                        ['title' => 'Automated Snapshots', 'description' => 'Point-in-time block snapshots before risky upgrades.'],
                        ['title' => 'Private VLAN Networking', 'description' => 'Unmetered private traffic between your instances in the same region.'],
                    ],
                ]],
                ['type' => 'testimonials', 'label' => 'Developer Feedback', 'config' => [
                    'title' => 'Trusted by DevOps Engineers',
                    'items' => [
                        ['quote' => 'Disk I/O and network jitter are consistently lower than hyperscalers at half the cost.', 'author' => 'Aarav M.', 'role' => 'Platform Lead'],
                        ['quote' => 'Instant provisioning and clean API integration made migrating 40 nodes effortless.', 'author' => 'Elena K.', 'role' => 'SRE'],
                    ],
                ]],
            ],
        ];
    }

    private function gameHosting(): array
    {
        return [
            'key' => 'game-hosting',
            'name' => 'Game Server Hosting — Arena',
            'category' => 'Game Server Hosting',
            'tagline' => 'High-frequency gaming layout with game title pills, emerald accents, and instant modpack deploy.',
            'description' => 'Designed for Minecraft, FiveM, Rust, ARK, and Valheim communities. Features Space Grotesk display headings, game switcher pills, emerald low-latency accents, and card pricing.',
            'highlights' => ['Game Title Switcher Hero', 'Space Grotesk Typography', 'Emerald Low-Ping Accents', 'Mod & Egg Showcase'],
            'design_tokens' => [
                'bg_primary' => '#05070B',
                'bg_secondary' => '#0B1017',
                'bg_card' => '#101622',
                'border_color' => '#1E293B',
                'text_primary' => '#F8FAFC',
                'text_muted' => '#94A3B8',
                'accent_primary' => '#059669',
                'accent_highlight' => '#34D399',
                'button_radius' => '14px',
                'card_radius' => '16px',
                'font_family' => 'Inter, system-ui, sans-serif',
                'heading_font' => "'Space Grotesk', Inter, sans-serif",
                'bg_treatment' => 'radial',
            ],
            'header_config' => [
                'nav_style' => 'pill',
                'region_badge' => 'LOW-PING · <15MS',
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'Game Panel',
                'register_label' => 'Start Server',
                'links' => [
                    ['label' => 'Games', 'url' => '#plans'],
                    ['label' => 'Features', 'url' => '#features'],
                    ['label' => 'FAQ', 'url' => '#faq'],
                ],
            ],
            'footer_config' => [
                'tagline' => 'Ultra-low-latency game servers powered by Petro-OBSIDRA & Wings.',
                'copyright' => 'OBSIDRA Gaming.',
                'columns' => [],
            ],
            'sections' => [
                ['type' => 'hero', 'label' => 'Game Switcher Hero', 'config' => [
                    'variant' => 'game_switcher',
                    'eyebrow' => 'RYZEN 9 7950X · ANYCAST DDOS PROTECTION',
                    'title' => 'Your world. Your rules. Zero lag.',
                    'subtitle' => 'One-click modpacks, SFTP access, automated backups, and real-time console control.',
                    'games' => ['Minecraft', 'FiveM', 'Rust', 'ARK', 'Valheim', 'CS2'],
                    'cta_text' => 'Pick Your Plan',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Open Game Panel',
                    'secondary_url' => '/',
                ]],
                ['type' => 'plans', 'label' => 'Game Server Plans', 'config' => [
                    'variant' => 'cards',
                    'eyebrow' => 'INSTANT DEPLOY',
                    'title' => 'Choose Your Server Power',
                    'subtitle' => 'Every plan includes DDoS protection, MySQL databases, and scheduled backups.',
                ]],
                ['type' => 'features', 'label' => 'Gamer Features', 'config' => [
                    'variant' => 'grid',
                    'eyebrow' => 'PANEL TOOLS',
                    'title' => 'Built for server owners & communities',
                    'items' => [
                        ['title' => 'Subuser Permissions', 'description' => 'Grant moderators console or file access with granular permissions.'],
                        ['title' => 'Automated Schedules', 'description' => 'Automate restarts, backups, and announcements on cron schedules.'],
                        ['title' => 'Always-On DDoS Shield', 'description' => 'Game-aware L7 filtering keeps raids and floods off your TPS.'],
                    ],
                ]],
                ['type' => 'faq', 'label' => 'Game FAQ', 'config' => [
                    'variant' => 'accordion',
                    'title' => 'Player & Owner FAQ',
                    'items' => [
                        ['q' => 'Can I switch games after purchasing?', 'a' => 'Yes, switch eggs or reinstall anytime from your control panel.'],
                        ['q' => 'Are modpacks and plugins supported?', 'a' => 'Full SFTP and web file manager access is included on every plan.'],
                    ],
                ]],
            ],
        ];
    }

    private function dedicatedHosting(): array
    {
        return [
            'key' => 'dedicated-hosting',
            'name' => 'Dedicated Server — Bare Metal',
            'category' => 'Dedicated Server Hosting',
            'tagline' => 'Enterprise bare-metal layout with hardware spec grid, amber accents, and contact/SLA block.',
            'description' => 'Built for single-tenant bare-metal servers. Features a hardware specification hero grid, ordered SLA capabilities, comparison pricing table, and direct solutions engineering contact.',
            'highlights' => ['Hardware Spec Hero Grid', 'Enterprise Amber Accents', 'Table Pricing', 'Solutions Contact Block'],
            'design_tokens' => [
                'bg_primary' => '#040406',
                'bg_secondary' => '#0A0B0F',
                'bg_card' => '#111218',
                'border_color' => '#272936',
                'text_primary' => '#F3F4F6',
                'text_muted' => '#9CA3AF',
                'accent_primary' => '#B45309',
                'accent_highlight' => '#E9B96E',
                'button_radius' => '6px',
                'card_radius' => '8px',
                'font_family' => 'Inter, system-ui, sans-serif',
                'heading_font' => 'Inter, system-ui, sans-serif',
                'bg_treatment' => 'grid',
            ],
            'header_config' => [
                'nav_style' => 'classic',
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'IPMI / Panel',
                'register_label' => 'Order Metal',
                'links' => [
                    ['label' => 'Hardware', 'url' => '#plans'],
                    ['label' => 'Network SLA', 'url' => '#features'],
                    ['label' => 'Sales', 'url' => '#contact'],
                ],
            ],
            'footer_config' => [
                'tagline' => 'Single-tenant bare-metal servers with 25GbE uplinks.',
                'copyright' => 'OBSIDRA Bare Metal.',
                'columns' => [],
            ],
            'sections' => [
                ['type' => 'hero', 'label' => 'Bare-Metal Spec Hero', 'config' => [
                    'variant' => 'hardware_grid',
                    'eyebrow' => 'SINGLE-TENANT BARE METAL',
                    'title' => 'Dedicated silicon. Full hardware isolation.',
                    'subtitle' => 'Zero hypervisor overhead, dual redundant PSUs, hardware RAID or ZFS, and private BGP.',
                    'cta_text' => 'View Bare-Metal Inventory',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Contact Sales',
                    'secondary_url' => '#contact',
                ]],
                ['type' => 'features', 'label' => 'SLA Capabilities', 'config' => [
                    'variant' => 'list_specs',
                    'eyebrow' => 'DATACENTER GRADE',
                    'title' => 'Enterprise Infrastructure Guarantees',
                    'items' => [
                        ['title' => 'Out-of-Band IPMI / KVMoIP', 'description' => 'Mount custom ISOs and power-cycle hardware directly over VPN.'],
                        ['title' => 'Redundant 2x 25GbE LACP', 'description' => 'Dual top-of-rack switches with BGP Anycast routing.'],
                        ['title' => '4-Hour Hardware Replacement', 'description' => 'On-site spares stocked in Tier-III+ facilities.'],
                    ],
                ]],
                ['type' => 'plans', 'label' => 'Dedicated Plans', 'config' => [
                    'variant' => 'comparison_table',
                    'eyebrow' => 'INVENTORY',
                    'title' => 'Dedicated Configurations',
                    'subtitle' => 'All servers include DDoS mitigation and /29 IPv4.',
                ]],
                ['type' => 'contact', 'label' => 'Solutions Engineering', 'config' => [
                    'eyebrow' => 'CUSTOM RACKS & COLO',
                    'title' => 'Need a Custom Cluster?',
                    'subtitle' => 'Reach out for multi-node private racks, custom NVMe layouts, or BYOIP BGP.',
                    'email' => 'sales@obsidra.fun',
                ]],
            ],
        ];
    }

    private function webHosting(): array
    {
        return [
            'key' => 'web-hosting',
            'name' => 'Web Hosting — Clean Studio',
            'category' => 'Web Hosting',
            'tagline' => 'Crisp light-mode web hosting layout with Plus Jakarta Sans typography and trust strip.',
            'description' => 'A bright, high-contrast web hosting storefront designed for agencies, WordPress, and static/SSR apps. Features light surfaces, indigo accents, logo cloud, plan cards, and customer testimonials.',
            'highlights' => ['Clean Light Theme', 'Plus Jakarta Sans Type', 'Trust Logo Strip', 'Testimonials + FAQ'],
            'design_tokens' => [
                'bg_primary' => '#F8FAFC',
                'bg_secondary' => '#F1F5F9',
                'bg_card' => '#FFFFFF',
                'border_color' => '#E2E8F0',
                'text_primary' => '#0F172A',
                'text_muted' => '#475569',
                'accent_primary' => '#4F46E5',
                'accent_highlight' => '#6366F1',
                'button_radius' => '10px',
                'card_radius' => '14px',
                'font_family' => "'Plus Jakarta Sans', Inter, sans-serif",
                'heading_font' => "'Plus Jakarta Sans', Inter, sans-serif",
                'bg_treatment' => 'none',
            ],
            'header_config' => [
                'nav_style' => 'classic',
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'Sign In',
                'register_label' => 'Start Hosting',
                'links' => [
                    ['label' => 'Hosting', 'url' => '#plans'],
                    ['label' => 'Features', 'url' => '#features'],
                    ['label' => 'Reviews', 'url' => '#testimonials'],
                    ['label' => 'FAQ', 'url' => '#faq'],
                ],
            ],
            'footer_config' => [
                'tagline' => 'Fast managed web hosting with free SSL & daily backups.',
                'copyright' => 'OBSIDRA Web.',
                'columns' => [],
            ],
            'sections' => [
                ['type' => 'hero', 'label' => 'Web Hosting Hero', 'config' => [
                    'variant' => 'centered_clean',
                    'alignment' => 'center',
                    'eyebrow' => 'MANAGED WEB & WORDPRESS HOSTING',
                    'title' => 'Fast, secure websites without server headaches.',
                    'subtitle' => 'Free automated SSL, HTTP/3 edge caching, daily backups, and one-click staging.',
                    'cta_text' => 'View Web Plans',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Customer Login',
                    'secondary_url' => '/auth/login',
                ]],
                ['type' => 'logo_cloud', 'label' => 'Stack Logos', 'config' => [
                    'title' => 'OPTIMIZED FOR MODERN WEB STACKS',
                    'items' => ['NGINX', 'PHP 8.3', 'NODE.JS', 'MARIADB', 'REDIS'],
                ]],
                ['type' => 'plans', 'label' => 'Web Plans', 'config' => [
                    'variant' => 'cards',
                    'eyebrow' => 'SIMPLE PRICING',
                    'title' => 'Web Hosting Packages',
                    'subtitle' => 'Everything you need to launch and scale your site.',
                ]],
                ['type' => 'features', 'label' => 'Web Features', 'config' => [
                    'variant' => 'grid',
                    'eyebrow' => 'INCLUDED FREE',
                    'title' => 'Built-in speed & security',
                    'items' => [
                        ['title' => 'Automated SSL Certificates', 'description' => 'Zero-config Let’s Encrypt TLS with auto-renewal.'],
                        ['title' => 'Daily Offsite Backups', 'description' => 'Restore files or databases in one click.'],
                        ['title' => 'Edge Caching & CDN', 'description' => 'Sub-100ms TTFB for global visitors.'],
                    ],
                ]],
                ['type' => 'testimonials', 'label' => 'Agency Reviews', 'config' => [
                    'title' => 'Loved by Web Agencies',
                    'items' => [
                        ['quote' => 'Moving 25 client sites to OBSIDRA cut our TTFB in half.', 'author' => 'Rohan S.', 'role' => 'Agency Founder'],
                        ['quote' => 'Clean billing, fast support, and zero surprise renewals.', 'author' => 'Maya D.', 'role' => 'Product Designer'],
                    ],
                ]],
            ],
        ];
    }

    private function techSaas(): array
    {
        return [
            'key' => 'tech-saas',
            'name' => 'Technology / SaaS — Nebula Platform',
            'category' => 'Technology / SaaS',
            'tagline' => 'Modern SaaS & developer platform layout with mesh gradient, left-aligned hero, and bento showcase.',
            'description' => 'Crafted for SaaS infrastructure, APIs, and PaaS products. Uses a dual-radial mesh backdrop, left-aligned editorial hero, metric strip, bento modules, and split CTA.',
            'highlights' => ['Mesh Gradient Backdrop', 'Editorial Left Hero', 'Bento Feature Grid', 'Split CTA Card'],
            'design_tokens' => [
                'bg_primary' => '#04060D',
                'bg_secondary' => '#0A0E1A',
                'bg_card' => '#0F1629',
                'border_color' => '#1E293B',
                'text_primary' => '#F1F5F9',
                'text_muted' => '#94A3B8',
                'accent_primary' => '#2563EB',
                'accent_highlight' => '#60A5FA',
                'button_radius' => '10px',
                'card_radius' => '16px',
                'font_family' => 'Inter, system-ui, sans-serif',
                'heading_font' => "'Space Grotesk', Inter, sans-serif",
                'bg_treatment' => 'mesh',
            ],
            'header_config' => [
                'nav_style' => 'classic',
                'sticky' => true,
                'show_login' => true,
                'show_register' => true,
                'login_label' => 'Sign In',
                'register_label' => 'Start Free',
                'links' => [
                    ['label' => 'Platform', 'url' => '#features'],
                    ['label' => 'Pricing', 'url' => '#plans'],
                    ['label' => 'Reviews', 'url' => '#testimonials'],
                ],
            ],
            'footer_config' => [
                'tagline' => 'Unified infrastructure APIs and customer control plane.',
                'copyright' => 'OBSIDRA Platform.',
                'columns' => [],
            ],
            'sections' => [
                ['type' => 'hero', 'label' => 'SaaS Editorial Hero', 'config' => [
                    'variant' => 'centered_clean',
                    'alignment' => 'left',
                    'eyebrow' => 'UNIFIED INFRASTRUCTURE PLATFORM',
                    'title' => 'Ship infrastructure products without building billing from scratch.',
                    'subtitle' => 'One control plane for provisioning, customer portals, webhooks, and multi-region compute.',
                    'cta_text' => 'View Platform Plans',
                    'cta_url' => '#plans',
                    'secondary_text' => 'Open Workspace',
                    'secondary_url' => '/',
                ]],
                ['type' => 'stats', 'label' => 'Platform Metrics', 'config' => [
                    'variant' => 'strip',
                    'items' => [
                        ['value' => '99.99%', 'label' => 'API Uptime'],
                        ['value' => '<45ms', 'label' => 'Edge Latency'],
                        ['value' => '100%', 'label' => 'Webhook Verified'],
                    ],
                ]],
                ['type' => 'features', 'label' => 'Platform Bento', 'config' => [
                    'variant' => 'bento',
                    'eyebrow' => 'DEVELOPER EXPERIENCE',
                    'title' => 'Everything your platform needs',
                    'items' => [
                        ['title' => 'Versioned REST API', 'description' => 'Typed endpoints for plans, provisioning, and customer telemetry.'],
                        ['title' => 'Signed Webhooks', 'description' => 'HMAC-verified Razorpay & Cashfree payment lifecycles.'],
                        ['title' => 'OIDC Ready Identity', 'description' => 'Centralized SSO and role-based access control.'],
                    ],
                ]],
                ['type' => 'plans', 'label' => 'SaaS Pricing', 'config' => [
                    'variant' => 'cards',
                    'eyebrow' => 'PLANS',
                    'title' => 'Predictable Platform Tiers',
                    'subtitle' => 'Scale smoothly as your workloads grow.',
                ]],
                ['type' => 'cta', 'label' => 'Bottom CTA', 'config' => [
                    'variant' => 'split_card',
                    'title' => 'Launch on OBSIDRA today',
                    'subtitle' => 'Deploy your first instance in under a minute.',
                    'cta_text' => 'Get Started',
                    'cta_url' => '#plans',
                ]],
            ],
        ];
    }
}
