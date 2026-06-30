<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['uuid', 'name', 'slug', 'required_level', 'mana_cost', 'asset_path', 'effects'];

    protected function casts(): array
    {
        return ['effects' => 'array'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'player_skills')->withPivot('rank')->withTimestamps();
    }
}
