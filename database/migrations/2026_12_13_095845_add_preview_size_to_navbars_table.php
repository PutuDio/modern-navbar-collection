<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navbars', function (Blueprint $table) {
            $table->unsignedInteger('preview_width')->default(1280)->after('preview_mode');
            $table->unsignedInteger('preview_height')->default(800)->after('preview_width');
        });
    }

    public function down(): void
    {
        Schema::table('navbars', function (Blueprint $table) {
            $table->dropColumn(['preview_width', 'preview_height']);
        });
    }
};