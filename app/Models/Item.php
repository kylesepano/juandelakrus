<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['uuid', 'name', 'slug', 'type', 'rarity', 'price', 'asset_path', 'stats', 'metadata'];

    protected function casts(): array
    {
        return ['stats' => 'array', 'metadata' => 'array'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
