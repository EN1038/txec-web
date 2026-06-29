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
        // 1. Add new ENUM values while keeping old ones to prevent truncation
        DB::statement("ALTER TABLE categories MODIFY COLUMN type ENUM('article', 'activity', 'blog', 'news', 'content') DEFAULT 'content'");
        DB::statement("ALTER TABLE tags MODIFY COLUMN type ENUM('article', 'activity', 'blog', 'news', 'content') DEFAULT 'content'");

        // 2. Update existing data from 'blog' to 'activity'
        DB::statement("UPDATE categories SET type = 'activity' WHERE type = 'blog'");
        DB::statement("UPDATE tags SET type = 'activity' WHERE type = 'blog'");
        DB::statement("UPDATE articles SET content_type = 'activity' WHERE content_type = 'blog'");

        // 3. Remove 'blog' from the ENUM
        DB::statement("ALTER TABLE categories MODIFY COLUMN type ENUM('article', 'activity', 'news', 'content') DEFAULT 'content'");
        DB::statement("ALTER TABLE tags MODIFY COLUMN type ENUM('article', 'activity', 'news', 'content') DEFAULT 'content'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse data updates (if possible)
        DB::statement("UPDATE articles SET content_type = 'blog' WHERE content_type = 'activity'");
        DB::statement("UPDATE tags SET type = 'blog' WHERE type = 'activity'");
        DB::statement("UPDATE categories SET type = 'blog' WHERE type = 'activity'");
        
        // Cannot cleanly revert ENUM column if there's news data, but we can reset ENUM definition
        DB::statement("ALTER TABLE categories MODIFY COLUMN type ENUM('article', 'blog', 'content') DEFAULT 'content'");
        DB::statement("ALTER TABLE tags MODIFY COLUMN type ENUM('article', 'blog', 'content') DEFAULT 'content'");
    }
};
