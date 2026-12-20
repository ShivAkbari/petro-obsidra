<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('plan_categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('icon', 64)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('service_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('category_id');
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_minor')->default(0);
            $table->char('currency', 3)->default('USD');
            $table->string('billing_cycle', 24)->default('monthly')->index();
            $table->unsignedInteger('cpu_limit')->default(0);
            $table->unsignedInteger('ram_limit_mb')->default(0);
            $table->unsignedInteger('storage_limit_mb')->default(0);
            $table->unsignedInteger('bandwidth_limit_mb')->default(0);
            $table->unsignedInteger('database_limit')->default(0);
            $table->unsignedInteger('backup_limit')->default(0);
            $table->unsignedInteger('server_limit')->default(1);
            $table->json('features')->nullable();
            $table->string('visibility', 24)->default('public')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('category_id')
                ->references('id')
                ->on('plan_categories')
                ->onDelete('restrict');
        });

        Schema::create('plan_purchases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('purchase_uuid', 36)->unique();
            $table->unsignedInteger('user_id');
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('category_id');
            $table->string('plan_name_snapshot', 150);
            $table->unsignedBigInteger('price_minor_snapshot');
            $table->char('currency_snapshot', 3)->default('USD');
            $table->string('billing_cycle_snapshot', 24);
            $table->json('resource_snapshot');
            $table->string('payment_method', 48)->default('manual_test_activation')->index();
            $table->string('status', 32)->default('completed')->index();
            $table->string('idempotency_key', 128)->nullable()->unique();
            $table->timestamp('activated_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('plan_id')
                ->references('id')
                ->on('service_plans')
                ->onDelete('restrict');

            $table->foreign('category_id')
                ->references('id')
                ->on('plan_categories')
                ->onDelete('restrict');
        });

        Schema::create('customer_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('service_uuid', 36)->unique();
            $table->unsignedInteger('user_id');
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('purchase_id');
            $table->string('plan_name', 150);
            $table->string('billing_cycle', 24);
            $table->string('status', 32)->default('active')->index();
            $table->string('provisioning_status', 32)->default('not_provisioned');
            $table->json('resource_limits');
            $table->timestamp('activated_at');
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('plan_id')
                ->references('id')
                ->on('service_plans')
                ->onDelete('restrict');

            $table->foreign('category_id')
                ->references('id')
                ->on('plan_categories')
                ->onDelete('restrict');

            $table->foreign('purchase_id')
                ->references('id')
                ->on('plan_purchases')
                ->onDelete('restrict');
        });

        $now = now();
        DB::table('plan_categories')->insert([
            [
                'name' => 'Game Hosting',
                'slug' => 'game-hosting',
                'description' => 'High-performance game server hosting powered by Wings.',
                'icon' => 'fa-gamepad',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Web Hosting',
                'slug' => 'web-hosting',
                'description' => 'Managed web hosting environments and sites.',
                'icon' => 'fa-globe',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'VPS Hosting',
                'slug' => 'vps-hosting',
                'description' => 'Dedicated virtual private servers with full root control.',
                'icon' => 'fa-server',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Domain Services',
                'slug' => 'domain-services',
                'description' => 'Domain registration, DNS, and edge routing.',
                'icon' => 'fa-at',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Other',
                'slug' => 'other',
                'description' => 'Additional OBSIDRA infrastructure and add-on services.',
                'icon' => 'fa-cubes',
                'sort_order' => 5,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_services');
        Schema::dropIfExists('plan_purchases');
        Schema::dropIfExists('service_plans');
        Schema::dropIfExists('plan_categories');
    }
};
