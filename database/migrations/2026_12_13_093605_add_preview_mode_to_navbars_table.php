<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navbars', function (Blueprint $table) {
            $table->string('preview_mode')->default('desktop')->after('tech');
        });
    }

    public function down(): void
    {
        Schema::table('navbars', function (Blueprint $table) {
            $table->dropColumn('preview_mode');
        });
    }
};