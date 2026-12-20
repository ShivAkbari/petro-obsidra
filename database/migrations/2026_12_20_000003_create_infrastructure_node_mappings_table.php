<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('infrastructure_node_mappings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('node_id');
            $table->unsignedBigInteger('provider_id');
            $table->string('connection_id', 64)->index();
            $table->string('external_node_id', 64);
            $table->string('sync_hash', 64)->nullable();
            $table->string('sync_status', 32)->default('synced');
            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->foreign('node_id')
                ->references('id')
                ->on('nodes')
                ->onDelete('cascade');

            $table->foreign('provider_id')
                ->references('id')
                ->on('infrastructure_providers')
                ->onDelete('cascade');

            $table->unique('node_id', 'infra_node_map_node_unique');
            $table->unique(
                ['provider_id', 'connection_id', 'external_node_id'],
                'infra_node_map_provider_conn_ext_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructure_node_mappings');
    }
};
