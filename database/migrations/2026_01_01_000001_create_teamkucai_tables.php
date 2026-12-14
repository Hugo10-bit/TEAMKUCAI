<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('event_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 50)->default('bj');
            $table->string('category_label', 60)->default('BJ');
            $table->string('image_path');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('game_rules', function (Blueprint $table) {
            $table->id();
            $table->string('game_name', 80)->default('Blackjack');
            $table->string('game_badge', 30)->default('BEJE');
            $table->string('game_icon', 16)->default('♠');
            $table->string('label_en');
            $table->string('label_id');
            $table->string('outcome_en', 80);
            $table->string('outcome_id', 80);
            $table->string('outcome_type', 20)->default('danger'); // danger | info | pos
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partner_teams', function (Blueprint $table) {
            $table->id();
            $table->string('name_prefix', 40)->default('TEAM');
            $table->string('name_suffix', 40);
            $table->string('chip_text', 100);
            $table->string('url');
            $table->string('world_api_url')->nullable();
            $table->string('fallback_world', 60)->nullable();
            $table->string('theme', 20)->default('wan'); // wan | sef | sena | htw
            $table->string('logo_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('domain', 120);
            $table->string('url');
            $table->string('badge_label', 40)->default('SELLER 1');
            $table->string('logo_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sellers');
        Schema::dropIfExists('partner_teams');
        Schema::dropIfExists('game_rules');
        Schema::dropIfExists('event_items');
        Schema::dropIfExists('site_settings');
    }
};
