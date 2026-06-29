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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge_text')->nullable();
            $table->string('badge_color')->default('#000000');
            $table->string('badge_bg')->default('#ffffff');
            $table->string('card_bg')->default('#ffffff');
            $table->text('description')->nullable();
            $table->integer('tier_level')->default(0);
            
            // Quotas for Steps
            $table->integer('step1_quota')->default(0);
            $table->integer('step2_quota')->default(0);
            $table->integer('step3_quota')->default(0);
            $table->boolean('is_enterprise')->default(false);
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
