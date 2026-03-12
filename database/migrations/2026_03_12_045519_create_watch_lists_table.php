<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('watch_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Name: মুভি বা সিরিজের নাম
            $table->integer('session')->nullable(); // Session/Season
            $table->string('genre')->nullable(); // Genre
            $table->string('episodes')->nullable(); // Episode (যেমন: 01-08)
            $table->string('release_date')->nullable(); // Release (String রাখা হলো কারণ শিটে "February 10, 2023" ফরম্যাটে আছে)
            $table->string('language')->nullable(); // Language
            $table->string('ott_platform')->nullable(); // OTT (Netflix, Amazon Prime etc.)
            $table->enum('watch_status', ['Done', 'Watching', 'Pending'])->default('Done'); // Watched status
            $table->string('remark_link')->nullable(); // Remark (IMDB বা ট্রেলারের লিংক)
            $table->year('associated_year'); // আপনার নিচের ইয়ারলি ট্যাবগুলোর (2018, 2023, 2024) জন্য এই কলাম
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_lists');
    }
};
