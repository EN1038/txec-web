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
            $table->date('event_date')->nullable()->after('published_at');
            $table->string('event_type', 50)->nullable()->after('event_date');
            $table->string('event_location', 255)->nullable()->after('event_type');
            $table->string('youtube_url', 255)->nullable()->after('event_location');
            $table->string('speaker_name', 255)->nullable()->after('youtube_url');
            $table->string('speaker_title', 255)->nullable()->after('speaker_name');
            $table->text('speaker_bio')->nullable()->after('speaker_title');
            $table->json('resources_json')->nullable()->after('speaker_bio');
            $table->json('gallery_images')->nullable()->after('resources_json');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn([
                'event_date',
                'event_type',
                'event_location',
                'youtube_url',
                'speaker_name',
                'speaker_title',
                'speaker_bio',
                'resources_json',
                'gallery_images',
            ]);
        });
    }
};
