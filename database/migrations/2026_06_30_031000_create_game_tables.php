<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->index();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('asset_path');
            $table->json('metadata')->default('{}');
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('type')->index();
            $table->string('rarity')->default('common')->index();
            $table->unsignedInteger('price')->default(0);
            $table->string('asset_path');
            $table->json('stats')->default('{}');
            $table->json('metadata')->default('{}');
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('required_level')->default(1)->index();
            $table->unsignedSmallInteger('mana_cost')->default(0);
            $table->string('asset_path');
            $table->json('effects')->default('{}');
            $table->timestamps();
        });

        Schema::create('enemies', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('level')->index();
            $table->unsignedInteger('health');
            $table->unsignedInteger('strength');
            $table->unsignedInteger('defense');
            $table->unsignedInteger('xp_reward');
            $table->unsignedInteger('gold_reward');
            $table->json('asset_paths')->default('{}');
            $table->json('drops')->default('[]');
            $table->timestamps();
        });

        Schema::create('quests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->string('title')->unique();
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedSmallInteger('required_level')->default(1)->index();
            $table->json('objectives')->default('[]');
            $table->json('rewards')->default('{}');
            $table->timestamps();
        });

        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('current_location_id')->constrained('locations')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('level')->default(1)->index();
            $table->unsignedInteger('xp')->default(0)->index();
            $table->unsignedInteger('gold')->default(0);
            $table->unsignedInteger('health')->default(100);
            $table->unsignedInteger('max_health')->default(100);
            $table->unsignedInteger('mana')->default(50);
            $table->unsignedInteger('max_mana')->default(50);
            $table->unsignedInteger('strength')->default(10);
            $table->unsignedInteger('defense')->default(8);
            $table->unsignedInteger('agility')->default(8);
            $table->unsignedInteger('faith')->default(10);
            $table->unsignedInteger('skill_points')->default(0);
            $table->timestamps();
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedSmallInteger('slot')->default(0);
            $table->json('metadata')->default('{}');
            $table->timestamps();
            $table->unique(['player_id', 'item_id']);
            $table->index(['player_id', 'slot']);
        });

        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->unique()->constrained()->cascadeOnDelete();
            foreach (['weapon', 'armor', 'helmet', 'shield', 'accessory', 'relic'] as $slot) {
                $table->foreignId($slot.'_item_id')->nullable()->constrained('items')->nullOnDelete();
            }
            $table->timestamps();
        });

        Schema::create('player_quests', function (Blueprint $table) {
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quest_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('accepted')->index();
            $table->json('progress')->default('{}');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->primary(['player_id', 'quest_id']);
        });

        Schema::create('player_skills', function (Blueprint $table) {
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('rank')->default(1);
            $table->timestamps();
            $table->primary(['player_id', 'skill_id']);
        });

        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('enemy_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('active')->index();
            $table->unsignedInteger('player_health');
            $table->unsignedInteger('enemy_health');
            $table->json('turn_log')->default('[]');
            $table->timestamps();
            $table->index(['player_id', 'status']);
        });

        Schema::create('leaderboard_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('score')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['leaderboard_entries', 'battles', 'player_skills', 'player_quests', 'equipment', 'inventories', 'players', 'quests', 'enemies', 'skills', 'items', 'locations'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
