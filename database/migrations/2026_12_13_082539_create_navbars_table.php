<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbars', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category');
            $table->string('category_label')->nullable();
            $table->string('tech')->nullable();
            $table->text('description_short')->nullable();
            $table->text('description_long')->nullable();
            $table->json('keywords')->nullable();
            $table->longText('code_html')->nullable();
            $table->longText('code_css')->nullable();
            $table->longText('code_js')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navbars');
    }
};