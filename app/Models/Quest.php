<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Quest extends Model
{
    use HasFactory;

    protected $fillable = ['uuid', 'location_id', 'title', 'slug', 'description', 'required_level', 'objectives', 'rewards', 'chapter', 'timeline_order', 'level_min', 'level_max', 'quest_type', 'is_main_story', 'moral_choices', 'unlocks', 'consequences'];

    protected function casts(): array
    {
        return ['objectives' => 'array', 'rewards' => 'array', 'moral_choices' => 'array', 'unlocks' => 'array', 'consequences' => 'array', 'is_main_story' => 'boolean'];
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
    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'player_quests')->withPivot(['status', 'progress', 'completed_at'])->withTimestamps();
    }
}
