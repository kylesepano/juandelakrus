<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->unsignedSmallInteger('chapter')->default(0)->index();
            $table->unsignedSmallInteger('level_min')->default(1)->index();
            $table->unsignedSmallInteger('level_max')->default(100);
            $table->unsignedSmallInteger('corruption')->default(0)->index();
        });

        Schema::table('enemies', function (Blueprint $table) {
            $table->unsignedSmallInteger('chapter')->default(0)->index();
            $table->boolean('is_boss')->default(false)->index();
        });

        Schema::table('quests', function (Blueprint $table) {
            $table->unsignedSmallInteger('chapter')->default(0)->index();
            $table->unsignedSmallInteger('timeline_order')->default(0)->index();
            $table->unsignedSmallInteger('level_min')->default(1)->index();
            $table->unsignedSmallInteger('level_max')->default(100);
            $table->string('quest_type')->default('side')->index();
            $table->boolean('is_main_story')->default(false)->index();
            $table->json('moral_choices')->default('[]');
            $table->json('unlocks')->default('[]');
            $table->json('consequences')->default('{}');
        });
    }

    public function down(): void
    {
        Schema::table('quests', function (Blueprint $table) {
            $table->dropColumn(['chapter', 'timeline_order', 'level_min', 'level_max', 'quest_type', 'is_main_story', 'moral_choices', 'unlocks', 'consequences']);
        });

        Schema::table('enemies', function (Blueprint $table) {
            $table->dropColumn(['chapter', 'is_boss']);
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['chapter', 'level_min', 'level_max', 'corruption']);
        });
    }
};
