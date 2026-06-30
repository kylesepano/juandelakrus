<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Battle;
use App\Models\Enemy;
use App\Services\BattleService;
use Illuminate\Http\Request;

class BattleController extends Controller
{
    public function start(Request $request, BattleService $service): GameResource
    {
        $data = $request->validate(['enemy_id' => ['required', 'exists:enemies,id']]);

        return new GameResource($service->start($request->user()->player, Enemy::findOrFail($data['enemy_id']))->load('enemy'));
    }

    public function act(Request $request, Battle $battle, BattleService $service): GameResource
    {
        abort_unless($battle->player_id === $request->user()->player->id, 403);
        $data = $request->validate(['action' => ['required', 'in:attack,skill,critical,defend,flee']]);

        if ($data['action'] === 'flee') {
            $battle->update(['status' => 'fled']);
            return new GameResource($battle->fresh(['enemy']));
        }

        return new GameResource($service->act($battle, $data['action']));
    }
}
