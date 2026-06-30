<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = ['player_id', 'item_id', 'quantity', 'slot', 'metadata'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function player(): BelongsTo { return $this->belongsTo(Player::class); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
