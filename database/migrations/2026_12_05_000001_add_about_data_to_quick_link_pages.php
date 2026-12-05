<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quick_link_pages', function (Blueprint $table) {
            $table->json('about_data')->nullable();
            $table->string('business_plan_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quick_link_pages', function (Blueprint $table) {
            $table->dropColumn(['about_data', 'business_plan_path']);
        });
    }
};
