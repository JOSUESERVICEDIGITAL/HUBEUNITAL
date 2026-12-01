<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quick_link_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title', 120);
            $table->longText('content')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('quick_link_pages')->insert([
            ['slug' => 'about', 'title' => 'About', 'content' => null, 'is_published' => false, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'advertise', 'title' => 'Advertise', 'content' => null, 'is_published' => false, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'privacy-policy', 'title' => 'Privacy & policy', 'content' => null, 'is_published' => false, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'terms-and-conditions', 'title' => 'Terms & conditions', 'content' => null, 'is_published' => false, 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'contact', 'title' => 'Contact', 'content' => null, 'is_published' => false, 'sort_order' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('quick_link_pages');
    }
};
