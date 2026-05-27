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
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['category', 'tags']);
            $table->unsignedBigInteger('category_id')->nullable()->after('id');
            $table->string('meta_title')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_description_en')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('allow_comments')->default(true);
            $table->string('content_type')->nullable();
            $table->integer('reading_time')->nullable();
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['category', 'tags']);
            $table->unsignedBigInteger('category_id')->nullable()->after('id');
            $table->string('meta_title')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_description_en')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('allow_comments')->default(true);
            $table->string('content_type')->nullable();
            $table->integer('reading_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->json('tags')->nullable();
            $table->dropColumn([
                'category_id', 'meta_title', 'meta_title_en', 'meta_description', 'meta_description_en',
                'is_featured', 'allow_comments', 'content_type', 'reading_time'
            ]);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->json('tags')->nullable();
            $table->dropColumn([
                'category_id', 'meta_title', 'meta_title_en', 'meta_description', 'meta_description_en',
                'is_featured', 'allow_comments', 'content_type', 'reading_time'
            ]);
        });
    }
};
