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
            $table->foreignId('cms_author_id')->nullable()->constrained('authors')->nullOnDelete();
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->foreignId('cms_author_id')->nullable()->constrained('authors')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['cms_author_id']);
            $table->dropColumn('cms_author_id');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropForeign(['cms_author_id']);
            $table->dropColumn('cms_author_id');
        });
    }
};
