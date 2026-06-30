<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $table = 'equipment';
    protected $fillable = ['player_id', 'weapon_item_id', 'armor_item_id', 'helmet_item_id', 'shield_item_id', 'accessory_item_id', 'relic_item_id'];

    public function player(): BelongsTo { return $this->belongsTo(Player::class); }
}
