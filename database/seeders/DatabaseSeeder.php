<?php

namespace Database\Seeders;

use App\Models\Enemy;
use App\Models\Equipment;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\LeaderboardEntry;
use App\Models\Location;
use App\Models\Player;
use App\Models\Quest;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $locations = $this->seedLocations();
        $items = $this->seedItems();
        $this->seedSkills();
        $this->seedEnemies($locations);
        $this->seedQuests($locations);
        $this->seedUsers($locations, $items);
    }

    private function seedLocations()
    {
        return collect([
            ['Barangay San Isidro', 'barangay-san-isidro', 1, 1, 10, 12, 'A hopeful barangay hub where Juan repairs the chapel and first receives the Krus ng Liwanag.'],
            ['Broken Chapel', 'broken-chapel', 1, 1, 10, 35, 'The storm-broken chapel where lightning awakens Juan and the first prophecy begins.'],
            ['Balete Forest', 'balete-forest', 2, 10, 20, 45, 'An ancient forest where travelers vanish and sacred trees groan beneath corruption.'],
            ['Enchanted River', 'enchanted-river', 3, 20, 30, 55, 'A once-luminous river turned black, watched by silent sirena and restless water spirits.'],
            ['Silent River', 'silent-river', 3, 20, 30, 65, 'The darkest bend of the river, where fishermen disappear and serpents stir below.'],
            ['Mount Makiling', 'mount-makiling', 4, 30, 40, 60, 'A sacred mountain where the guardian Diwata asks Juan to heal a fallen Kapre clan.'],
            ['Diwata Shrine', 'diwata-shrine', 4, 30, 40, 18, 'A shrine of healing, advanced crafting, and communion with mountain guardians.'],
            ['Midnight Barrios', 'midnight-barrios', 5, 40, 50, 72, 'Scattered villages under night raids from the Manananggal Queen.'],
            ['Old Spanish Church', 'old-spanish-church', 6, 50, 60, 58, 'Ruins of bells, stone, and old records revealing the war between Light and Darkness.'],
            ['Ancient Spanish Ruins', 'ancient-spanish-ruins', 6, 50, 60, 70, 'Forgotten ruins where corrupted guardians protect the sixth seal.'],
            ['Forgotten Kingdom', 'forgotten-kingdom', 6, 50, 60, 80, 'A buried kingdom whose history reveals Anino was once a guardian.'],
            ['Bakunawa Cave', 'bakunawa-cave', 7, 60, 75, 88, 'A moonlit cavern where the moon-eating serpent coils around stolen light.'],
            ['Moonless Coast', 'moonless-coast', 7, 60, 75, 82, 'A storm-battered coast where allies gather as the moon disappears.'],
            ['Heart of Darkness', 'heart-of-darkness', 8, 75, 100, 100, 'The ancient sanctuary beneath the archipelago where Anino offers Juan power and despair.'],
            ['Underground Sanctuary', 'underground-sanctuary', 8, 75, 100, 96, 'The final descent through the seals beneath mountains, rivers, caves, and churches.'],
            ['Marketplace', 'marketplace', 0, 1, 100, 5, 'Stalls, smithing, potions, scrolls, world events, and wandering merchants.'],
        ])->mapWithKeys(fn ($row) => [$row[1] => Location::updateOrCreate(
            ['slug' => $row[1]],
            [
                'name' => $row[0],
                'chapter' => $row[2],
                'level_min' => $row[3],
                'level_max' => $row[4],
                'corruption' => $row[5],
                'description' => $row[6],
                'asset_path' => "/assets/maps/{$row[1]}.svg",
                'metadata' => [
                    'story_role' => $row[2] === 0 ? 'hub' : 'campaign',
                    'objects' => ['trees', 'rocks', 'bushes', 'houses', 'churches', 'rivers', 'bridges', 'torches', 'fences', 'chests'],
                ],
            ]
        )]);
    }

    private function seedItems()
    {
        $rows = [
            ['Kampilan', 'kampilan', 'weapon', 90, ['strength' => 7]],
            ['Barong', 'barong', 'weapon', 65, ['strength' => 5, 'agility' => 1]],
            ['Spear', 'spear', 'weapon', 70, ['strength' => 4]],
            ['Bow', 'bow', 'weapon', 80, ['agility' => 5]],
            ['Bamboo Shield', 'bamboo-shield', 'shield', 55, ['defense' => 4]],
            ['Salakot', 'salakot', 'helmet', 45, ['defense' => 2]],
            ['Leather Armor', 'leather-armor', 'armor', 75, ['defense' => 5]],
            ['Sacred Robe', 'sacred-robe', 'armor', 85, ['faith' => 5, 'mana' => 15]],
            ['Anting-Anting', 'anting-anting', 'accessory', 120, ['faith' => 6]],
            ['Cross Relic', 'cross-relic', 'relic', 150, ['faith' => 8]],
            ['Coconut Healing Potion', 'coconut-potion', 'potion', 25, ['heal' => 40]],
            ['Scroll of Hope', 'scroll', 'scroll', 35, ['mana' => 25]],
            ['Gold Bundle', 'gold', 'currency', 1, []],
            ['Treasure Chest', 'treasure-chest', 'quest', 250, []],
            ['Skill Book', 'skill-book', 'skill_book', 100, ['skill_points' => 1]],
            ['First Cross Fragment', 'first-cross-fragment', 'quest', 0, ['seal' => 1]],
            ['Second Cross Fragment', 'second-cross-fragment', 'quest', 0, ['seal' => 2]],
            ['Third Cross Fragment', 'third-cross-fragment', 'quest', 0, ['seal' => 3]],
            ['Fourth Cross Fragment', 'fourth-cross-fragment', 'quest', 0, ['seal' => 4]],
            ['Fifth Cross Fragment', 'fifth-cross-fragment', 'quest', 0, ['seal' => 5]],
            ['Sixth Cross Fragment', 'sixth-cross-fragment', 'quest', 0, ['seal' => 6]],
            ['The Seventh Cross', 'the-seventh-cross', 'relic', 0, ['seal' => 7, 'faith' => 20]],
            ['Krus ng Liwanag', 'krus-ng-liwanag', 'relic', 0, ['faith' => 30, 'hope' => 20]],
            ['Kampilan ng Liwanag', 'kampilan-ng-liwanag', 'weapon', 1200, ['strength' => 38, 'faith' => 15]],
            ['Shield of Saint Michael', 'shield-of-saint-michael', 'shield', 1100, ['defense' => 34, 'faith' => 12]],
            ['Salakot of the Pilgrim', 'salakot-of-the-pilgrim', 'helmet', 950, ['defense' => 18, 'agility' => 8]],
            ['Rosary of Hope', 'rosary-of-hope', 'accessory', 1000, ['faith' => 28, 'mana' => 40]],
            ['Armor of the Bayani', 'armor-of-the-bayani', 'armor', 1250, ['defense' => 36, 'strength' => 10]],
            ['Lantern of Faith', 'lantern-of-faith', 'relic', 1150, ['faith' => 35, 'corruption_resist' => 25]],
        ];

        return collect($rows)->mapWithKeys(function ($row) {
            $folder = in_array($row[2], ['weapon', 'shield', 'helmet', 'armor', 'accessory', 'relic'], true) ? 'equipment' : 'icons';
            $asset = file_exists(public_path("assets/{$folder}/{$row[1]}.svg")) ? "/assets/{$folder}/{$row[1]}.svg" : '/assets/icons/cross-fragment.svg';

            return [$row[1] => Item::updateOrCreate(['slug' => $row[1]], [
                'name' => $row[0],
                'type' => $row[2],
                'rarity' => $row[3] >= 900 || str_contains($row[1], 'fragment') ? 'legendary' : ($row[3] > 100 ? 'rare' : 'common'),
                'price' => $row[3],
                'asset_path' => $asset,
                'stats' => $row[4],
                'metadata' => ['campaign_item' => str_contains($row[1], 'fragment') || $row[1] === 'krus-ng-liwanag'],
            ])];
        });
    }

    private function seedSkills(): void
    {
        collect([
            ['Bayani Slash', 'bayani-slash', 1, 8, ['damage' => 22]],
            ['Shield of Faith', 'shield-of-faith', 1, 10, ['defense' => 8]],
            ['Light of the Krus', 'light-of-the-krus', 2, 14, ['holy_damage' => 30]],
            ['Cleansing Flame', 'cleansing-flame', 3, 18, ['burn' => 12, 'corruption_cleanse' => 8]],
            ['Diwata Heal', 'diwata-heal', 20, 16, ['heal' => 35]],
            ['Kulog Burst', 'kulog-burst', 30, 22, ['lightning' => 42]],
            ['Divine Protection', 'divine-protection', 40, 24, ['shield' => 50]],
            ['Holy Strike', 'holy-strike', 50, 20, ['damage' => 55]],
        ])->each(fn ($row) => Skill::updateOrCreate(['slug' => $row[1]], [
            'name' => $row[0],
            'required_level' => $row[2],
            'mana_cost' => $row[3],
            'asset_path' => "/assets/skills/{$row[1]}.svg",
            'effects' => $row[4],
        ]));
    }

    private function seedEnemies($locations): void
    {
        collect([
            ['Wild Aswang', 'wild-aswang', 'barangay-san-isidro', 1, 52, 12, 4, 35, 20, 1, false],
            ['Corrupted Duwende', 'corrupted-duwende', 'barangay-san-isidro', 2, 48, 10, 6, 38, 22, 1, false],
            ['Forest Wolf', 'forest-wolf', 'balete-forest', 3, 58, 13, 4, 42, 24, 1, false],
            ['Dark Crow', 'dark-crow', 'broken-chapel', 4, 44, 14, 3, 40, 18, 1, false],
            ['Tikbalang Guardian', 'tikbalang-guardian', 'balete-forest', 10, 180, 24, 13, 180, 120, 1, true],
            ['Tikbalang', 'tikbalang', 'balete-forest', 12, 95, 18, 8, 75, 45, 2, false],
            ['Hari ng Tikbalang', 'hari-ng-tikbalang', 'balete-forest', 20, 260, 32, 18, 300, 180, 2, true],
            ['Corrupted Sirena', 'corrupted-sirena', 'enchanted-river', 22, 145, 28, 12, 155, 90, 3, false],
            ['Water Spirit', 'water-spirit', 'silent-river', 24, 130, 24, 16, 145, 85, 3, false],
            ['River Serpent', 'river-serpent', 'silent-river', 26, 170, 30, 14, 170, 105, 3, false],
            ['Reyna ng Sirena', 'reyna-ng-sirena', 'enchanted-river', 30, 340, 38, 22, 420, 240, 3, true],
            ['Kapre', 'kapre', 'mount-makiling', 32, 210, 36, 20, 210, 120, 4, false],
            ['Forest Giant', 'forest-giant', 'mount-makiling', 35, 260, 40, 24, 240, 140, 4, false],
            ['Shadow Spirit', 'shadow-spirit', 'diwata-shrine', 36, 180, 34, 18, 225, 135, 4, false],
            ['Fallen Kapre King', 'fallen-kapre-king', 'mount-makiling', 40, 460, 48, 30, 600, 330, 4, true],
            ['Aswang', 'aswang', 'midnight-barrios', 42, 210, 42, 18, 245, 150, 5, false],
            ['Manananggal', 'manananggal', 'midnight-barrios', 45, 240, 46, 18, 280, 170, 5, false],
            ['Queen Manananggal', 'queen-manananggal', 'midnight-barrios', 50, 560, 56, 28, 760, 430, 5, true],
            ['Corrupted Priest', 'corrupted-priest', 'old-spanish-church', 52, 250, 44, 24, 330, 190, 6, false],
            ['Ancient Knight', 'ancient-knight', 'ancient-spanish-ruins', 55, 300, 50, 34, 380, 220, 6, false],
            ['Dark Guardian', 'dark-guardian', 'forgotten-kingdom', 58, 340, 54, 32, 430, 250, 6, false],
            ['Lord Sigbin', 'lord-sigbin', 'forgotten-kingdom', 60, 650, 65, 38, 900, 520, 6, true],
            ['Sirena', 'sirena', 'moonless-coast', 62, 290, 48, 26, 410, 240, 7, false],
            ['Sigbin', 'sigbin', 'moonless-coast', 65, 330, 56, 28, 460, 270, 7, false],
            ['Bakunawa', 'bakunawa', 'bakunawa-cave', 75, 980, 82, 50, 1500, 900, 7, true],
            ['Anino', 'anino', 'heart-of-darkness', 100, 1600, 100, 72, 3000, 0, 8, true],
        ])->each(fn ($row) => Enemy::updateOrCreate(['slug' => $row[1]], [
            'name' => $row[0],
            'location_id' => $locations[$row[2]]->id,
            'level' => $row[3],
            'health' => $row[4],
            'strength' => $row[5],
            'defense' => $row[6],
            'xp_reward' => $row[7],
            'gold_reward' => $row[8],
            'chapter' => $row[9],
            'is_boss' => $row[10],
            'asset_paths' => ['idle' => "/assets/enemies/{$row[1]}-idle.svg", 'attack' => "/assets/enemies/{$row[1]}-attack.svg", 'defeated' => "/assets/enemies/{$row[1]}-defeated.svg", 'portrait' => "/assets/enemies/{$row[1]}-portrait.svg"],
            'drops' => [['item' => 'gold', 'chance' => .85], ['item' => 'material', 'chance' => .25], ['item' => 'cross-fragment', 'chance' => $row[10] ? .4 : .03]],
        ]));
    }

    private function seedQuests($locations): void
    {
        $main = [
            [1, 10, 'The Broken Chapel', 'the-broken-chapel', 'broken-chapel', 'Repair the destroyed chapel cross, receive the Krus ng Liwanag, and investigate the first signs of Kadiliman.', ['Inventory', 'Equipment', 'Healing', 'Crafting'], 'First Cross Fragment'],
            [1, 20, 'Livestock in the Dark', 'livestock-in-the-dark', 'barangay-san-isidro', 'Track stolen livestock and choose how to handle a starving Aswang driven by corruption.', ['Moral Choices', 'Reputation'], 'Hope + Trust'],
            [1, 30, 'Tikbalang Guardian', 'tikbalang-guardian-quest', 'balete-forest', 'Face the guardian blocking San Isidro and claim the First Cross Fragment.', ['Chapter 2 Route'], 'First Cross Fragment'],
            [2, 40, 'Pilgrims of the Balete Road', 'pilgrims-of-the-balete-road', 'balete-forest', 'Escort pilgrims through shifting trails while sacred trees whisper warnings.', ['Skill Tree'], 'Pilgrim Trust'],
            [2, 50, 'Cleanse the Sacred Trees', 'cleanse-the-sacred-trees', 'balete-forest', 'Rescue woodcutters, cleanse corrupted roots, and recover relics lost in the forest.', ['Mount System', 'Rare Equipment'], 'Second Cross Fragment'],
            [2, 60, 'Hari ng Tikbalang', 'hari-ng-tikbalang-quest', 'balete-forest', 'Defeat the Tikbalang King and restore the second seal.', ['Chapter 3 Route'], 'Second Cross Fragment'],
            [3, 70, 'The Silent River', 'the-silent-river', 'silent-river', 'Investigate black waters, missing fishermen, and the songs that vanished overnight.', ['Fishing', 'Alchemy'], 'River Access'],
            [3, 80, 'Reyna ng Sirena', 'reyna-ng-sirena-quest', 'enchanted-river', 'Free the Sirena Queen from despair and restore the Third Cross Fragment.', ['Water Skills'], 'Third Cross Fragment'],
            [4, 90, 'Diwata of Makiling', 'diwata-of-makiling', 'diwata-shrine', 'Answer the guardian Diwata and learn why the Kapre clan fell silent.', ['Advanced Crafting'], 'Diwata Blessing'],
            [4, 100, 'The Fallen Kapre King', 'the-fallen-kapre-king', 'mount-makiling', 'Redeem or defeat the fallen king and recover the Fourth Cross Fragment.', ['Epic Equipment'], 'Fourth Cross Fragment'],
            [5, 110, 'Wings of Midnight', 'wings-of-midnight', 'midnight-barrios', 'Defend villages from night raids and recruit allies for the coming darkness.', ['Village Defense', 'NPC Recruitment'], 'Companion NPCs'],
            [5, 120, 'Queen Manananggal', 'queen-manananggal-quest', 'midnight-barrios', 'Break the queen army before entire barrios vanish.', ['Advanced Skills'], 'Fifth Cross Fragment'],
            [6, 130, 'The Forgotten Kingdom', 'the-forgotten-kingdom', 'forgotten-kingdom', 'Study ancient ruins and discover that Anino was once a guardian who chose power.', ['Ancient Lore'], 'Seal History'],
            [6, 140, 'Lord Sigbin', 'lord-sigbin-quest', 'forgotten-kingdom', 'Defeat the Lord Sigbin and recover the Sixth Cross Fragment.', ['Chapter 7 Route'], 'Sixth Cross Fragment'],
            [7, 150, 'Bakunawa Rises', 'bakunawa-rises', 'moonless-coast', 'Gather allies as the moon disappears, seas rage, and islands shake.', ['Large Scale Battles'], 'United Allies'],
            [7, 160, 'The Seventh Cross', 'the-seventh-cross-quest', 'bakunawa-cave', 'Face Bakunawa and unite the Seven Crosses of Light.', ['Final Chapter'], 'The Seventh Cross'],
            [8, 170, 'The Heart of Darkness', 'the-heart-of-darkness', 'heart-of-darkness', 'Descend beneath the archipelago and confront Anino temptations of power, wealth, and glory.', ['Ending Choice'], 'Ending Branch'],
            [8, 180, 'Anino, Lord of Endless Darkness', 'anino-lord-of-endless-darkness', 'underground-sanctuary', 'Decide whether Juan restores light, sacrifices himself, or falls to corruption.', ['New Game Plus'], 'Campaign Ending'],
        ];

        foreach ($main as $row) {
            Quest::updateOrCreate(['slug' => $row[3]], [
                'title' => $row[2],
                'location_id' => $locations[$row[4]]->id,
                'description' => $row[5],
                'chapter' => $row[0],
                'timeline_order' => $row[1],
                'level_min' => max(1, ($row[0] - 1) * 10),
                'level_max' => $row[0] === 8 ? 100 : $row[0] * 10,
                'required_level' => max(1, ($row[0] - 1) * 10),
                'quest_type' => 'main',
                'is_main_story' => true,
                'objectives' => [['type' => 'story', 'target' => $row[4], 'needed' => 1]],
                'rewards' => ['xp' => $row[0] * 160, 'gold' => $row[0] * 95, 'major_reward' => $row[7]],
                'unlocks' => $row[6],
                'moral_choices' => $this->moralChoices($row[0]),
                'consequences' => ['hope' => 5, 'trust' => 4, 'corruption_reduced' => 8],
            ]);
        }

        $sideCategories = ['Lost Child', 'Missing Farmer', 'Haunted Well', 'Barangay Dispute', 'Escort Pilgrims', 'Gather Herbs', 'Hunt Monsters', 'Deliver Letters', 'Repair Bridges', 'Rescue Merchants', 'Recover Sacred Relics', 'Defeat Bandits', 'Help Fishermen', 'Bless the Harvest', 'Build Community Projects', 'Restore Old Churches', 'Investigate Strange Lights', 'Protect Festivals', 'Treasure Hunting'];
        foreach ($sideCategories as $index => $title) {
            $location = $locations->values()[$index % $locations->count()];
            Quest::updateOrCreate(['slug' => str($title)->slug()->toString()], [
                'title' => $title,
                'location_id' => $location->id,
                'description' => "{$title} is an optional bayanihan quest that changes town hope, trust, reputation, and corruption spread.",
                'chapter' => $location->chapter,
                'timeline_order' => 500 + $index,
                'level_min' => $location->level_min,
                'level_max' => $location->level_max,
                'required_level' => $location->level_min,
                'quest_type' => 'side',
                'is_main_story' => false,
                'objectives' => [['type' => 'community', 'target' => $location->slug, 'needed' => 1]],
                'rewards' => ['xp' => 70 + ($index * 10), 'gold' => 40 + ($index * 7), 'reputation' => 3],
                'unlocks' => ['Hidden Dialogue', 'Shop Discount Chance'],
                'moral_choices' => [['choice' => 'Help with compassion', 'effect' => 'hope_up'], ['choice' => 'Ignore the town', 'effect' => 'corruption_spreads']],
                'consequences' => ['hope' => 2, 'trust' => 2, 'reputation' => 3],
            ]);
        }
    }

    private function moralChoices(int $chapter): array
    {
        if ($chapter === 1) {
            return [
                ['choice' => 'Kill the starving Aswang', 'effect' => 'fear_down_trust_mixed'],
                ['choice' => 'Capture it safely', 'effect' => 'trust_up'],
                ['choice' => 'Discover why it steals', 'effect' => 'hope_up_redemption_path'],
                ['choice' => 'Find another solution', 'effect' => 'best_reputation'],
            ];
        }

        if ($chapter === 8) {
            return [
                ['choice' => 'Reject Anino and restore all Seven Crosses', 'ending' => 'The Light Prevails'],
                ['choice' => 'Sacrifice Juan as the new seal', 'ending' => 'The Broken Cross'],
                ['choice' => 'Accept selfish power repeatedly', 'ending' => 'The Fallen Bearer'],
            ];
        }

        return [
            ['choice' => 'Show compassion', 'effect' => 'hope_up'],
            ['choice' => 'Seek revenge', 'effect' => 'corruption_risk'],
            ['choice' => 'Ask the community for bayanihan', 'effect' => 'trust_up'],
        ];
    }

    private function seedUsers($locations, $items): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@example.com'], ['name' => 'Admin Captain', 'password' => 'password', 'is_admin' => true]);
        $user = User::updateOrCreate(['email' => 'juan@example.com'], ['name' => 'Juan Player', 'password' => 'password', 'is_admin' => false]);

        foreach ([$admin, $user] as $account) {
            $player = Player::updateOrCreate(
                ['user_id' => $account->id],
                ['current_location_id' => $locations['barangay-san-isidro']->id, 'name' => $account->name, 'gold' => 220]
            );
            Equipment::updateOrCreate(['player_id' => $player->id], [
                'weapon_item_id' => $items['kampilan']->id,
                'shield_item_id' => $items['bamboo-shield']->id,
                'relic_item_id' => $items['krus-ng-liwanag']->id,
            ]);

            foreach (['kampilan', 'bamboo-shield', 'coconut-potion', 'scroll', 'cross-relic', 'skill-book', 'krus-ng-liwanag'] as $slot => $slug) {
                Inventory::updateOrCreate(
                    ['player_id' => $player->id, 'item_id' => $items[$slug]->id],
                    ['quantity' => $slug === 'coconut-potion' ? 3 : 1, 'slot' => $slot]
                );
            }

            $player->skills()->syncWithoutDetaching(Skill::whereIn('slug', ['bayani-slash', 'shield-of-faith'])->pluck('id'));
            LeaderboardEntry::updateOrCreate(['player_id' => $player->id], ['score' => 1000 + $player->xp]);
        }
    }
}
