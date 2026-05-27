<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name_th');
            $table->string('name_en')->nullable();
            $table->string('slug')->unique();
            $table->string('color')->nullable();
            $table->enum('type', ['article', 'blog', 'content'])->default('content');
            $table->enum('status', ['active', 'archived'])->default('active');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('tags')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tags');
    }
};
