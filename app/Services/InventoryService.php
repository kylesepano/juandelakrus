<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Player;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function buy(Player $player, Item $item, int $quantity = 1): Player
    {
        return DB::transaction(function () use ($player, $item, $quantity) {
            $cost = $item->price * $quantity;
            abort_if($player->gold < $cost, 422, 'Not enough gold.');

            $player->decrement('gold', $cost);
            $row = Inventory::firstOrNew(['player_id' => $player->id, 'item_id' => $item->id]);
            $row->quantity = ($row->exists ? $row->quantity : 0) + $quantity;
            $row->slot = $row->exists ? $row->slot : (int) $player->inventory()->max('slot') + 1;
            $row->save();

            return $player->fresh(['inventory.item', 'equipment']);
        });
    }
}
