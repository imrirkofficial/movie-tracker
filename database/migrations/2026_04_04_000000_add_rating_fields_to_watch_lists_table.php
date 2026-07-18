<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('watch_lists', function (Blueprint $table) {
            $table->tinyInteger('rating')->unsigned()->nullable()->after('watch_status');
            $table->text('import_notes')->nullable()->after('rating');
            $table->date('watched_date')->nullable()->after('import_notes');
        });
    }

    public function down(): void
    {
        Schema::table('watch_lists', function (Blueprint $table) {
            $table->dropColumn(['rating', 'import_notes', 'watched_date']);
        });
    }
};
