<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Quest;
use App\Services\PlayerProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestController extends Controller
{
    public function accept(Request $request, Quest $quest): GameResource
    {
        $player = $request->user()->player;
        $player->quests()->syncWithoutDetaching([$quest->id => ['status' => 'accepted', 'progress' => '{}']]);

        return new GameResource($player->fresh(['quests']));
    }

    public function complete(Request $request, Quest $quest, PlayerProgressService $progress): GameResource
    {
        $player = $request->user()->player;

        DB::transaction(function () use ($player, $quest, $progress) {
            $pivot = $player->quests()->where('quest_id', $quest->id)->firstOrFail()->pivot;
            abort_if($pivot->status === 'completed', 422, 'Quest reward already claimed.');
            $rewards = $quest->rewards;
            $progress->addRewards($player, $rewards['xp'] ?? 0, $rewards['gold'] ?? 0);
            $player->quests()->updateExistingPivot($quest->id, ['status' => 'completed', 'completed_at' => now()]);
        });

        return new GameResource($player->fresh(['quests']));
    }
}
