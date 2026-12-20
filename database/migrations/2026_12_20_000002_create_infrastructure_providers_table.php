<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('infrastructure_providers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('provider_uuid', 36)->unique();
            $table->string('connection_id', 64)->unique();
            $table->string('provider_type', 32)->index();
            $table->string('name', 120);
            $table->string('endpoint_url', 512)->nullable();
            $table->text('encrypted_credentials')->nullable();
            $table->json('capabilities')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->string('sync_status', 32)->default('pending');
            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_providers');
    }
};
