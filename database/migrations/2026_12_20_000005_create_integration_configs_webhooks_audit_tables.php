<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('integration_configurations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('integration_key', 64)->unique();
            $table->string('display_name', 120);
            $table->boolean('is_enabled')->default(false)->index();
            $table->text('encrypted_config')->nullable();
            $table->json('public_settings')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('webhook_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('event_uuid', 36)->unique();
            $table->string('source', 64)->index();
            $table->string('event_type', 128)->index();
            $table->string('idempotency_key', 128)->unique();
            $table->json('payload');
            $table->string('status', 32)->default('pending')->index();
            $table->unsignedInteger('attempts')->default(0);
            $table->unsignedInteger('max_attempts')->default(5);
            $table->timestamp('next_retry_at')->nullable()->index();
            $table->timestamp('processed_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();
        });

        Schema::create('integration_audit_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('actor_type', 32);
            $table->string('actor_id', 64)->nullable();
            $table->string('integration_key', 64)->index();
            $table->string('action', 128)->index();
            $table->string('target_type', 64)->nullable();
            $table->string('target_id', 64)->nullable();
            $table->string('status', 32)->index();
            $table->string('ip_address', 45)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_audit_logs');
        Schema::dropIfExists('webhook_events');
        Schema::dropIfExists('integration_configurations');
    }
};
