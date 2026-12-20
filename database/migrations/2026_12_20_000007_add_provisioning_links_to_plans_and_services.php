<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('service_plans', function (Blueprint $table) {
            $table->unsignedInteger('egg_id')->nullable()->after('category_id');
            $table->unsignedInteger('node_id')->nullable()->after('egg_id');

            $table->foreign('egg_id')
                ->references('id')
                ->on('eggs')
                ->nullOnDelete();

            $table->foreign('node_id')
                ->references('id')
                ->on('nodes')
                ->nullOnDelete();
        });

        Schema::table('customer_services', function (Blueprint $table) {
            $table->unsignedInteger('server_id')->nullable()->after('purchase_id');
            $table->text('provisioning_error')->nullable()->after('provisioning_status');

            $table->foreign('server_id')
                ->references('id')
                ->on('servers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('customer_services', function (Blueprint $table) {
            $table->dropForeign(['server_id']);
            $table->dropColumn(['server_id', 'provisioning_error']);
        });

        Schema::table('service_plans', function (Blueprint $table) {
            $table->dropForeign(['egg_id']);
            $table->dropForeign(['node_id']);
            $table->dropColumn(['egg_id', 'node_id']);
        });
    }
};
