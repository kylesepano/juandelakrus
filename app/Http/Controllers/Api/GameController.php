<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Enemy;
use App\Models\Item;
use App\Models\LeaderboardEntry;
use App\Models\Location;
use App\Models\Quest;
use App\Models\Skill;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(): array
    {
        return [
            'locations' => GameResource::collection(Location::with(['enemies', 'quests'])->get()),
            'items' => GameResource::collection(Item::orderBy('type')->orderBy('name')->paginate(50)),
            'skills' => GameResource::collection(Skill::orderBy('required_level')->get()),
            'enemies' => GameResource::collection(Enemy::with('location')->orderBy('level')->get()),
            'quests' => GameResource::collection(Quest::with('location')->orderBy('required_level')->get()),
            'leaderboard' => GameResource::collection(LeaderboardEntry::with('player')->orderByDesc('score')->paginate(20)),
        ];
    }

    public function player(Request $request): GameResource
    {
        return new GameResource($request->user()->player()->with(['location', 'inventory.item', 'equipment', 'quests', 'skills'])->firstOrFail());
    }

    public function buy(Request $request, InventoryService $inventory): GameResource
    {
        $data = $request->validate(['item_id' => ['required', 'exists:items,id'], 'quantity' => ['sometimes', 'integer', 'min:1', 'max:99']]);
        $player = $inventory->buy($request->user()->player, Item::findOrFail($data['item_id']), $data['quantity'] ?? 1);

        return new GameResource($player);
    }
}
