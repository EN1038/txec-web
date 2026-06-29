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
            $table->string('comment_placement')->default('footer');
            $table->integer('comment_popup_scroll')->default(50)->nullable();
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('comment_placement')->default('footer');
            $table->integer('comment_popup_scroll')->default(50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['comment_placement', 'comment_popup_scroll']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['comment_placement', 'comment_popup_scroll']);
        });
    }
};
