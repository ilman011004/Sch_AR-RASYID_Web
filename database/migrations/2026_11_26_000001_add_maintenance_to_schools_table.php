<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->json('maintenance_pages')->nullable()->after('form_schema');
            $table->string('maintenance_message', 500)->nullable()->after('maintenance_pages');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['maintenance_pages', 'maintenance_message']);
        });
    }
};
