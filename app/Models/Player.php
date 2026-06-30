<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Player extends Model
{
    use HasFactory;

    protected $fillable = ['uuid', 'user_id', 'current_location_id', 'name', 'level', 'xp', 'gold', 'health', 'max_health', 'mana', 'max_mana', 'strength', 'defense', 'agility', 'faith', 'skill_points'];

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function location(): BelongsTo { return $this->belongsTo(Location::class, 'current_location_id'); }
    public function inventory(): HasMany { return $this->hasMany(Inventory::class); }
    public function equipment(): HasOne { return $this->hasOne(Equipment::class); }
    public function battles(): HasMany { return $this->hasMany(Battle::class); }
    public function quests(): BelongsToMany { return $this->belongsToMany(Quest::class, 'player_quests')->withPivot(['status', 'progress', 'completed_at'])->withTimestamps(); }
    public function skills(): BelongsToMany { return $this->belongsToMany(Skill::class, 'player_skills')->withPivot('rank')->withTimestamps(); }
}
