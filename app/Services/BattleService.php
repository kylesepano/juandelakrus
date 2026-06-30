<?php

namespace App\Services;

use App\Models\Battle;
use App\Models\Enemy;
use App\Models\Player;
use Illuminate\Support\Facades\DB;

class BattleService
{
    public function __construct(private PlayerProgressService $progress) {}

    public function start(Player $player, Enemy $enemy): Battle
    {
        return Battle::create([
            'player_id' => $player->id,
            'enemy_id' => $enemy->id,
            'player_health' => $player->health,
            'enemy_health' => $enemy->health,
            'turn_log' => ["{$enemy->name} appears."],
        ]);
    }

    public function act(Battle $battle, string $action): Battle
    {
        return DB::transaction(function () use ($battle, $action) {
            $battle->load(['player', 'enemy']);
            abort_if($battle->status !== 'active', 422, 'Battle is already finished.');

            $guard = $action === 'defend' ? 6 : 0;
            $damage = match ($action) {
                'skill' => max(4, $battle->player->faith + 12 - intdiv($battle->enemy->defense, 2)),
                'critical' => max(8, ($battle->player->strength * 2) - $battle->enemy->defense),
                default => max(3, $battle->player->strength - intdiv($battle->enemy->defense, 2)),
            };

            $battle->enemy_health = max(0, $battle->enemy_health - $damage);
            $log = $battle->turn_log;
            $log[] = "Juan used {$action} for {$damage} damage.";

            if ($battle->enemy_health === 0) {
                $battle->status = 'won';
                $log[] = "Victory over {$battle->enemy->name}.";
                $this->progress->addRewards($battle->player, $battle->enemy->xp_reward, $battle->enemy->gold_reward);
            } else {
                $taken = max(1, $battle->enemy->strength - $battle->player->defense - $guard);
                $battle->player_health = max(0, $battle->player_health - $taken);
                $log[] = "{$battle->enemy->name} dealt {$taken} damage.";
                if ($battle->player_health === 0) {
                    $battle->status = 'lost';
                }
            }

            $battle->turn_log = array_slice($log, -12);
            $battle->save();

            return $battle->fresh(['player', 'enemy']);
        });
    }
}
