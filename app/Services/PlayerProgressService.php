<?php

namespace App\Services;

use App\Models\LeaderboardEntry;
use App\Models\Player;

class PlayerProgressService
{
    public function addRewards(Player $player, int $xp, int $gold): Player
    {
        $player->xp += $xp;
        $player->gold += $gold;

        while ($player->xp >= $this->xpForNextLevel($player->level)) {
            $player->xp -= $this->xpForNextLevel($player->level);
            $player->level++;
            $player->skill_points++;
            $player->max_health += 12;
            $player->max_mana += 6;
            $player->strength += 2;
            $player->defense += 1;
            $player->faith += 1;
            $player->health = $player->max_health;
            $player->mana = $player->max_mana;
        }

        $player->save();
        LeaderboardEntry::updateOrCreate(['player_id' => $player->id], ['score' => ($player->level * 1000) + $player->xp]);

        return $player;
    }

    public function xpForNextLevel(int $level): int
    {
        return 100 + (($level - 1) * 75);
    }
}
