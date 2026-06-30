<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Enemy extends Model
{
    use HasFactory;

    protected $fillable = ['uuid', 'location_id', 'name', 'slug', 'level', 'health', 'strength', 'defense', 'xp_reward', 'gold_reward', 'asset_paths', 'drops', 'chapter', 'is_boss'];

    protected function casts(): array
    {
        return ['asset_paths' => 'array', 'drops' => 'array', 'is_boss' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function location(): BelongsTo { return $this->belongsTo(Location::class); }
}
