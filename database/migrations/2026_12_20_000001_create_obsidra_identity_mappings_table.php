<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('obsidra_identity_mappings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('user_id');
            $table->string('obsidra_user_id', 64)->index();
            $table->string('tenant_id', 64)->nullable()->index();
            $table->string('oidc_issuer', 255)->nullable();
            $table->string('oidc_subject', 255)->nullable();
            $table->string('link_method', 32)->default('explicit_link');
            $table->string('link_status', 32)->default('active')->index();
            $table->json('metadata')->nullable();
            $table->timestamp('linked_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->unique(['obsidra_user_id', 'tenant_id'], 'obsidra_identity_user_tenant_unique');
            $table->unique(['oidc_issuer', 'oidc_subject'], 'obsidra_identity_oidc_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obsidra_identity_mappings');
    }
};
