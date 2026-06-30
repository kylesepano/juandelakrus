<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Battle extends Model
{
    protected $fillable = ['uuid', 'player_id', 'enemy_id', 'status', 'player_health', 'enemy_health', 'turn_log'];

    protected function casts(): array
    {
        return ['turn_log' => 'array'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function player(): BelongsTo { return $this->belongsTo(Player::class); }
    public function enemy(): BelongsTo { return $this->belongsTo(Enemy::class); }
}
