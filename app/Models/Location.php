<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Location extends Model
{
    use HasFactory;

    protected $fillable = ['uuid', 'name', 'slug', 'description', 'asset_path', 'metadata', 'chapter', 'level_min', 'level_max', 'corruption'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function enemies(): HasMany { return $this->hasMany(Enemy::class); }
    public function quests(): HasMany { return $this->hasMany(Quest::class); }
}
