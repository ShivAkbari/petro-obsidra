<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'selected_template_key')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('selected_template_key', 64)->nullable()->index()->after('root_admin');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'selected_template_key')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('selected_template_key');
            });
        }
    }
};
