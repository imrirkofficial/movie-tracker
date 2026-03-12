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
        Schema::table('watch_lists', function (Blueprint $table) {
            $table->string('poster_path')->nullable()->after('name'); // পোস্টার সেভ করার জন্য
        });
    }

    public function down(): void
    {
        Schema::table('watch_lists', function (Blueprint $table) {
            $table->dropColumn('poster_path');
        });
    }
};
