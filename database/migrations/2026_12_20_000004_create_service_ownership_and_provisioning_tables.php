<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_ownerships', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('obsidra_service_id', 64)->unique();
            $table->string('obsidra_user_id', 64)->index();
            $table->string('tenant_id', 64)->nullable()->index();
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedBigInteger('provider_id');
            $table->string('service_type', 32)->index();
            $table->unsignedInteger('local_server_id')->nullable();
            $table->string('external_resource_id', 128)->nullable()->index();
            $table->string('status', 32)->default('active')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('provider_id')
                ->references('id')
                ->on('infrastructure_providers')
                ->onDelete('restrict');

            $table->foreign('local_server_id')
                ->references('id')
                ->on('servers')
                ->nullOnDelete();
        });

        Schema::create('provisioning_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('idempotency_key', 128)->unique();
            $table->string('obsidra_order_id', 64)->index();
            $table->string('obsidra_service_id', 64)->index();
            $table->unsignedBigInteger('provider_id');
            $table->string('action', 32)->index();
            $table->string('status', 32)->default('pending')->index();
            $table->json('payload')->nullable();
            $table->json('result')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('provider_id')
                ->references('id')
                ->on('infrastructure_providers')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provisioning_records');
        Schema::dropIfExists('service_ownerships');
    }
};
