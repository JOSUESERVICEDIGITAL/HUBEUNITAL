<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quick_link_pages', function (Blueprint $table) {
            $table->json('terms_data')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quick_link_pages', function (Blueprint $table) {
            $table->dropColumn('terms_data');
        });
    }
};
