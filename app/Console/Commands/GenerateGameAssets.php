<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateGameAssets extends Command
{
    protected $signature = 'game:assets';
    protected $description = 'Generate lightweight placeholder SVG assets and AI art prompt documentation.';

    public function handle(): int
    {
        $root = public_path('assets');
        foreach (['characters', 'enemies', 'npc', 'icons', 'equipment', 'skills', 'maps', 'ui', 'effects', 'audio', 'logo'] as $dir) {
            File::ensureDirectoryExists("{$root}/{$dir}");
        }

        $characters = ['juan-idle', 'juan-walk', 'juan-attack', 'juan-hurt'];
        $juanDirections = ['down', 'up', 'left', 'right'];
        $npcs = ['villager', 'merchant', 'barangay-captain', 'priest', 'elder', 'blacksmith'];
        $enemies = ['tikbalang', 'aswang', 'manananggal', 'kapre', 'tiyanak', 'duwende', 'sigbin', 'sirena', 'bakunawa', 'wild-aswang', 'corrupted-duwende', 'forest-wolf', 'dark-crow', 'tikbalang-guardian', 'hari-ng-tikbalang', 'corrupted-sirena', 'water-spirit', 'river-serpent', 'reyna-ng-sirena', 'forest-giant', 'shadow-spirit', 'fallen-kapre-king', 'queen-manananggal', 'corrupted-priest', 'ancient-knight', 'dark-guardian', 'lord-sigbin', 'anino'];
        $icons = ['weapon', 'armor', 'shield', 'helmet', 'potion', 'scroll', 'gold', 'quest-item', 'material', 'relic', 'skill-book', 'key', 'treasure-chest', 'coconut-potion', 'cross-fragment', 'krus-ng-liwanag', 'hope', 'trust', 'reputation'];
        $equipment = ['kampilan', 'barong', 'spear', 'bow', 'bamboo-shield', 'salakot', 'leather-armor', 'sacred-robe', 'anting-anting', 'cross-relic', 'kampilan-ng-liwanag', 'shield-of-saint-michael', 'salakot-of-the-pilgrim', 'rosary-of-hope', 'armor-of-the-bayani', 'lantern-of-faith'];
        $skills = ['bayani-slash', 'shield-of-faith', 'light-of-the-krus', 'cleansing-flame', 'diwata-heal', 'kulog-burst', 'divine-protection', 'holy-strike'];
        $ui = ['inventory-slot', 'equipment-slot', 'health-bar', 'mana-bar', 'xp-bar', 'gold-icon', 'quest-icon', 'skill-tree-node', 'shop-interface', 'button', 'scroll-panel', 'parchment-window', 'dialog-box', 'wooden-frame', 'tooltip-window', 'loading-screen'];
        $maps = ['barangay-san-isidro', 'balete-forest', 'mount-makiling', 'old-spanish-church', 'diwata-shrine', 'enchanted-river', 'bakunawa-cave', 'marketplace', 'broken-chapel', 'silent-river', 'midnight-barrios', 'forgotten-kingdom', 'ancient-spanish-ruins', 'moonless-coast', 'heart-of-darkness', 'underground-sanctuary'];
        $objects = ['wooden-signpost', 'campfire', 'crate', 'barrel', 'market-stall', 'stone-ruin', 'altar', 'cross-monument', 'lantern', 'balete-tree'];
        $effects = ['sword-slash', 'light-beam', 'fire', 'lightning', 'healing', 'explosion', 'smoke', 'dust', 'critical-hit', 'shield-animation', 'corruption-spread', 'seal-restored', 'eclipse-shadow'];
        $worldEvents = ['typhoon', 'barangay-festival', 'eclipse', 'full-moon', 'harvest-season', 'pilgrimage', 'bandit-ambush', 'monster-invasion', 'earthquake', 'wandering-merchant'];

        foreach ($characters as $name) {
            File::put("{$root}/characters/{$name}.svg", $this->sprite($name, '#2f6f4e', '#f2d08a', $this->poseFromName($name)));
        }
        foreach ($juanDirections as $direction) {
            File::put("{$root}/characters/juan-idle-{$direction}.svg", $this->directionalJuan('idle', $direction));
            File::put("{$root}/characters/juan-walk-{$direction}.svg", $this->directionalJuan('walk', $direction));
        }
        foreach ($npcs as $name) {
            File::put("{$root}/npc/{$name}.svg", $this->sprite($name, '#7b4a2f', '#f0c16b', 'idle'));
        }
        foreach ($enemies as $name) {
            foreach (['idle', 'attack', 'defeated'] as $pose) {
                File::put("{$root}/enemies/{$name}-{$pose}.svg", $this->enemy($name, $pose));
            }
            File::put("{$root}/enemies/{$name}-portrait.svg", $this->portrait($name));
        }
        foreach ($icons as $name) {
            File::put("{$root}/icons/{$name}.svg", $this->icon($name, '#c88c35'));
        }
        foreach ($equipment as $name) {
            File::put("{$root}/equipment/{$name}.svg", $this->icon($name, '#5f7f95'));
        }
        foreach ($skills as $name) {
            File::put("{$root}/skills/{$name}.svg", $this->icon($name, '#f0d55d'));
        }
        foreach ($ui as $name) {
            File::put("{$root}/ui/{$name}.svg", $this->panel($name));
        }
        foreach ($maps as $name) {
            File::put("{$root}/maps/{$name}.svg", $this->map($name));
        }
        foreach ($objects as $name) {
            File::put("{$root}/maps/{$name}.svg", $this->object($name));
        }
        foreach ($effects as $name) {
            File::put("{$root}/effects/{$name}.svg", $this->effect($name));
        }
        foreach ($worldEvents as $name) {
            File::put("{$root}/ui/{$name}.svg", $this->panel($name));
        }

        File::put("{$root}/logo/juan-de-la-krus-logo.svg", $this->logo());
        File::put(public_path('assets/audio/README.md'), "# Browser-generated placeholder audio\n\nThe React client uses the Web Audio API for button, attack, critical hit, level up, quest complete, item pickup, gold pickup, victory, and game over sounds. Replace this folder with production audio files later.\n");
        File::put(base_path('ASSET_PROMPTS.md'), $this->prompts([...$characters, ...array_map(fn ($d) => "juan-idle-{$d}", $juanDirections), ...array_map(fn ($d) => "juan-walk-{$d}", $juanDirections), ...$npcs, ...$enemies, ...$icons, ...$equipment, ...$skills, ...$ui, ...$maps, ...$objects, ...$effects, ...$worldEvents, 'pitong-krus-ng-liwanag', 'anino-final-boss-arena', 'new-game-plus-badge', 'game-logo']));

        $this->info('Generated placeholder assets in public/assets.');
        return self::SUCCESS;
    }

    private function svg(string $body, int $w = 128, int $h = 128): string
    {
        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$w} {$h}\" role=\"img\">{$body}</svg>";
    }

    private function poseFromName(string $name): string
    {
        return match (true) {
            str_contains($name, 'walk') => 'walk',
            str_contains($name, 'attack') => 'attack',
            str_contains($name, 'hurt') => 'hurt',
            default => 'idle',
        };
    }

    private function animationStyle(): string
    {
        return '<style>
            .bob{animation:bob 1.4s ease-in-out infinite;transform-origin:64px 72px}
            .walk{animation:walkBob .55s ease-in-out infinite;transform-origin:64px 76px}
            .attack{animation:lunge .65s ease-in-out infinite;transform-origin:64px 76px}
            .hurt{animation:hurt .5s ease-in-out infinite;transform-origin:64px 76px}
            .arm-l{animation:armSwing .55s ease-in-out infinite alternate;transform-origin:51px 59px}
            .arm-r{animation:armSwing .55s ease-in-out infinite alternate-reverse;transform-origin:77px 59px}
            .leg-l{animation:legSwing .55s ease-in-out infinite alternate;transform-origin:55px 96px}
            .leg-r{animation:legSwing .55s ease-in-out infinite alternate-reverse;transform-origin:73px 96px}
            .slash{animation:slashFlash .65s ease-in-out infinite;opacity:.2}
            .enemy-idle{animation:bob 1.6s ease-in-out infinite;transform-origin:64px 70px}
            .enemy-attack{animation:enemyStrike .75s ease-in-out infinite;transform-origin:64px 70px}
            .enemy-defeated{animation:defeatedFade 1.8s ease-in-out infinite;transform-origin:64px 92px}
            @keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
            @keyframes walkBob{0%,100%{transform:translate(0,0) rotate(-1deg)}50%{transform:translate(2px,-5px) rotate(1deg)}}
            @keyframes lunge{0%,100%{transform:translateX(0)}45%{transform:translateX(8px) rotate(2deg)}}
            @keyframes hurt{0%,100%{transform:translateX(0)}25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}
            @keyframes armSwing{from{transform:rotate(-16deg)}to{transform:rotate(18deg)}}
            @keyframes legSwing{from{transform:rotate(13deg)}to{transform:rotate(-13deg)}}
            @keyframes slashFlash{0%,100%{opacity:0;transform:translateX(-10px) rotate(-18deg)}45%{opacity:1;transform:translateX(8px) rotate(10deg)}}
            @keyframes enemyStrike{0%,100%{transform:translateX(0) rotate(0)}45%{transform:translateX(-7px) rotate(-6deg)}}
            @keyframes defeatedFade{0%,100%{opacity:.75;transform:scaleY(.8) translateY(12px)}50%{opacity:.45;transform:scaleY(.75) translateY(16px)}}
        </style>';
    }

    private function label(string $name, int $y = 118): string
    {
        $text = e(Str::headline($name));
        return "<text x=\"64\" y=\"{$y}\" text-anchor=\"middle\" font-family=\"Arial\" font-size=\"9\" fill=\"#2b170e\">{$text}</text>";
    }

    private function sprite(string $name, string $body, string $accent, string $pose): string
    {
        $class = match ($pose) {
            'walk' => 'walk',
            'attack' => 'attack',
            'hurt' => 'hurt',
            default => 'bob',
        };
        $slash = $pose === 'attack' ? '<path class="slash" d="M73 51 L111 22" stroke="#fff7b0" stroke-width="9" stroke-linecap="round"/>' : '';
        $hurtMark = $pose === 'hurt' ? '<path d="M87 24 l9 -9 M91 15 l5 9" stroke="#b33a2f" stroke-width="4" stroke-linecap="round"/>' : '';
        $arms = $pose === 'walk'
            ? '<path class="arm-l" d="M51 58 L32 75" stroke="#4a2a18" stroke-width="7" stroke-linecap="round"/><path class="arm-r" d="M77 58 L98 72" stroke="#4a2a18" stroke-width="7" stroke-linecap="round"/>'
            : '<path d="M50 58 L30 70" stroke="#4a2a18" stroke-width="7" stroke-linecap="round"/><path d="M76 56 L96 68" stroke="#4a2a18" stroke-width="7" stroke-linecap="round"/>';
        $legs = $pose === 'walk'
            ? '<path class="leg-l" d="M55 96 L45 120" stroke="#2b170e" stroke-width="7" stroke-linecap="round"/><path class="leg-r" d="M73 96 L84 120" stroke="#2b170e" stroke-width="7" stroke-linecap="round"/>'
            : '<path d="M54 96 L45 120 M74 96 L84 120" stroke="#2b170e" stroke-width="7" stroke-linecap="round"/>';

        return $this->svg($this->animationStyle()."<rect width=\"128\" height=\"128\" rx=\"8\" fill=\"#e7c98b\"/><g class=\"{$class}\"><circle cx=\"64\" cy=\"28\" r=\"16\" fill=\"{$accent}\"/>{$hurtMark}<path d=\"M42 50 Q64 36 86 50 L82 96 Q64 108 46 96 Z\" fill=\"{$body}\" stroke=\"#2b170e\" stroke-width=\"3\"/>{$arms}{$slash}{$legs}</g>".$this->label($name));
    }

    private function directionalJuan(string $pose, string $direction): string
    {
        $walk = $pose === 'walk';
        $bodyShift = $walk ? '<animateTransform attributeName="transform" attributeType="XML" type="translate" values="0 0;0 -3;0 0" dur=".38s" repeatCount="indefinite"/>' : '';
        $face = match ($direction) {
            'up' => '<path d="M47 31 C51 17 77 17 81 31 L79 48 C70 39 58 39 49 48Z" fill="#2b2118"/><path d="M55 43 Q64 49 73 43" stroke="#5b3523" stroke-width="4" fill="none" stroke-linecap="round"/>',
            'left' => '<circle cx="57" cy="42" r="3" fill="#2b2118"/><path d="M44 46 Q39 50 44 55" fill="#a96543"/><path d="M49 56 Q57 61 65 56" stroke="#6f3f25" stroke-width="3" fill="none" stroke-linecap="round"/>',
            'right' => '<circle cx="71" cy="42" r="3" fill="#2b2118"/><path d="M84 46 Q89 50 84 55" fill="#a96543"/><path d="M63 56 Q71 61 79 56" stroke="#6f3f25" stroke-width="3" fill="none" stroke-linecap="round"/>',
            default => '<circle cx="56" cy="43" r="3" fill="#2b2118"/><circle cx="72" cy="43" r="3" fill="#2b2118"/><path d="M58 56 Q64 61 70 56" stroke="#6f3f25" stroke-width="3" fill="none" stroke-linecap="round"/>',
        };
        $hair = $direction === 'up'
            ? '<path d="M45 28 C48 14 79 14 83 29 C73 24 57 24 45 28Z" fill="#211914"/>'
            : '<path d="M43 35 C46 18 61 13 76 20 C84 24 87 32 85 41 C75 34 59 31 43 35Z" fill="#2b2118"/><path d="M51 25 H77 L73 16 H55Z" fill="#8b4c2e"/>';
        $arms = match ($direction) {
            'left' => '<path d="M47 67 L30 76" stroke="#b86f47" stroke-width="8" stroke-linecap="round"/><path d="M78 67 L88 78" stroke="#b86f47" stroke-width="8" stroke-linecap="round"/>',
            'right' => '<path d="M50 67 L40 78" stroke="#b86f47" stroke-width="8" stroke-linecap="round"/><path d="M81 67 L98 76" stroke="#b86f47" stroke-width="8" stroke-linecap="round"/>',
            default => '<path d="M47 68 L34 84" stroke="#b86f47" stroke-width="8" stroke-linecap="round"/><path d="M81 68 L94 84" stroke="#b86f47" stroke-width="8" stroke-linecap="round"/>',
        };
        $legs = $walk
            ? '<path d="M56 94 L46 117" stroke="#4b2e1f" stroke-width="8" stroke-linecap="round"><animate attributeName="d" values="M56 94 L46 117;M56 94 L57 117;M56 94 L46 117" dur=".38s" repeatCount="indefinite"/></path><path d="M72 94 L84 117" stroke="#4b2e1f" stroke-width="8" stroke-linecap="round"><animate attributeName="d" values="M72 94 L84 117;M72 94 L71 117;M72 94 L84 117" dur=".38s" repeatCount="indefinite"/></path>'
            : '<path d="M56 94 L51 117" stroke="#4b2e1f" stroke-width="8" stroke-linecap="round"/><path d="M72 94 L77 117" stroke="#4b2e1f" stroke-width="8" stroke-linecap="round"/>';

        return $this->svg("<ellipse cx=\"64\" cy=\"116\" rx=\"24\" ry=\"7\" fill=\"#211914\" opacity=\".2\"/><g>{$bodyShift}<path d=\"M44 62 Q64 48 84 62 L81 96 Q64 108 47 96Z\" fill=\"#2f6f4e\" stroke=\"#2b170e\" stroke-width=\"4\"/>{$arms}<circle cx=\"64\" cy=\"42\" r=\"22\" fill=\"#c78355\" stroke=\"#2b170e\" stroke-width=\"4\"/>{$hair}{$face}<path d=\"M60 66 L64 73 L68 66\" fill=\"#f6d36b\"/>{$legs}</g>".$this->label("juan {$pose} {$direction}"));
    }

    private function enemy(string $name, string $pose): string
    {
        $fill = $pose === 'defeated' ? '#6d6a60' : (Str::contains($name, 'bakunawa') ? '#253b62' : '#5b2d44');
        $tilt = $pose === 'attack' ? ' rotate(-8 64 64)' : '';
        $class = 'enemy-'.$pose;
        $strike = $pose === 'attack' ? '<path class="slash" d="M34 35 L98 84" stroke="#d34d3f" stroke-width="8" stroke-linecap="round"/>' : '';
        return $this->svg($this->animationStyle()."<rect width=\"128\" height=\"128\" rx=\"8\" fill=\"#1d2b24\"/><g class=\"{$class}\" transform=\"{$tilt}\"><path d=\"M28 93 C30 42 49 23 66 23 C91 23 103 48 99 96 C83 108 49 108 28 93Z\" fill=\"{$fill}\" stroke=\"#f0c16b\" stroke-width=\"3\"/><circle cx=\"54\" cy=\"54\" r=\"4\" fill=\"#ffd36d\"/><circle cx=\"75\" cy=\"54\" r=\"4\" fill=\"#ffd36d\"/><path d=\"M42 78 Q64 88 86 78\" stroke=\"#ffd36d\" stroke-width=\"4\" fill=\"none\"/>{$strike}</g>".$this->label($name.' '.$pose));
    }

    private function portrait(string $name): string
    {
        return $this->svg("<rect width=\"128\" height=\"128\" rx=\"18\" fill=\"#3b251b\"/><circle cx=\"64\" cy=\"56\" r=\"35\" fill=\"#68405a\" stroke=\"#f0c16b\" stroke-width=\"5\"/><circle cx=\"52\" cy=\"54\" r=\"5\" fill=\"#fff1a6\"/><circle cx=\"76\" cy=\"54\" r=\"5\" fill=\"#fff1a6\"/>".$this->label($name, 112));
    }

    private function icon(string $name, string $color): string
    {
        return $this->svg("<rect width=\"128\" height=\"128\" rx=\"14\" fill=\"#f3db9f\" stroke=\"#6f3e24\" stroke-width=\"5\"/><circle cx=\"64\" cy=\"64\" r=\"38\" fill=\"{$color}\" opacity=\".9\"/><path d=\"M38 80 L88 30 M50 88 L96 42\" stroke=\"#fff7c0\" stroke-width=\"9\" stroke-linecap=\"round\"/><path d=\"M40 92 H88\" stroke=\"#2b170e\" stroke-width=\"7\" stroke-linecap=\"round\"/>".$this->label($name));
    }

    private function panel(string $name): string
    {
        return $this->svg("<rect x=\"8\" y=\"14\" width=\"112\" height=\"92\" rx=\"8\" fill=\"#e9c987\" stroke=\"#6f3e24\" stroke-width=\"7\"/><path d=\"M18 30 H110 M18 92 H110\" stroke=\"#9b693d\" stroke-width=\"4\"/><circle cx=\"24\" cy=\"24\" r=\"5\" fill=\"#6f3e24\"/><circle cx=\"104\" cy=\"24\" r=\"5\" fill=\"#6f3e24\"/>".$this->label($name));
    }

    private function map(string $name): string
    {
        return $this->svg("<rect width=\"256\" height=\"160\" fill=\"#446f4a\"/><path d=\"M0 115 C55 92 88 130 138 100 S210 72 256 100 V160 H0Z\" fill=\"#365f3d\"/><path d=\"M0 56 C58 78 93 30 154 58 S211 88 256 44\" fill=\"none\" stroke=\"#5fb5d1\" stroke-width=\"16\"/><rect x=\"42\" y=\"74\" width=\"32\" height=\"25\" fill=\"#8a4f2e\"/><polygon points=\"36,74 58,54 80,74\" fill=\"#c77b34\"/><circle cx=\"190\" cy=\"76\" r=\"18\" fill=\"#274f32\"/><rect x=\"184\" y=\"82\" width=\"10\" height=\"26\" fill=\"#5d341f\"/><path d=\"M112 92 H150\" stroke=\"#9b693d\" stroke-width=\"8\"/>".$this->label($name, 148), 256, 160);
    }

    private function object(string $name): string
    {
        return $this->svg("<rect width=\"128\" height=\"128\" rx=\"8\" fill=\"#dfc081\"/><rect x=\"38\" y=\"44\" width=\"52\" height=\"48\" fill=\"#7a4a2a\" stroke=\"#321b10\" stroke-width=\"5\"/><path d=\"M32 44 H96 M32 70 H96\" stroke=\"#d99c4a\" stroke-width=\"5\"/>".$this->label($name));
    }

    private function effect(string $name): string
    {
        return $this->svg("<rect width=\"128\" height=\"128\" rx=\"8\" fill=\"#17251d\"/><path d=\"M28 86 C50 18 78 20 101 86 C80 70 53 70 28 86Z\" fill=\"#f0d55d\" opacity=\".85\"/><path d=\"M42 94 C55 48 75 44 87 94\" fill=\"#f26f3f\"/>".$this->label($name));
    }

    private function logo(): string
    {
        return $this->svg("<rect width=\"420\" height=\"160\" rx=\"12\" fill=\"#3f2115\"/><path d=\"M210 18 V94 M174 48 H246\" stroke=\"#f7e4b8\" stroke-width=\"14\" stroke-linecap=\"round\"/><text x=\"210\" y=\"124\" text-anchor=\"middle\" font-family=\"Georgia,serif\" font-size=\"39\" font-weight=\"700\" fill=\"#f7e4b8\">Juan de la Krus</text>", 420, 160);
    }

    private function prompts(array $names): string
    {
        $base = "# Juan de la Krus Asset Prompts\n\nUse a consistent Filipino fantasy RPG style: respectful light-versus-darkness theme, hand-painted 2D game art, warm parchment and carved wood UI, tasteful Baybayin-inspired motifs, readable silhouettes, no real religious figures as combat targets.\n\nCampaign reference: Juan is an ordinary farmer from Barangay San Isidro chosen by the Krus ng Liwanag to restore the Pitong Krus ng Liwanag. The visual arc should move from hopeful barangay warmth, to corrupted forests and rivers, to moonless seas, then to the Heart of Darkness beneath the archipelago.\n\nAnimation note: current placeholder SVGs are single-file animated SVGs using embedded CSS. For production art, create either a transparent PNG/WebP sprite sheet or separate frame files for idle, walk, attack, hurt, and defeated poses. Keep frame dimensions consistent, centered on the same foot/base point, with clean silhouettes at small UI sizes.\n\n";
        foreach ($names as $name) {
            $title = Str::headline($name);
            $animation = $this->animationPrompt($name);
            $base .= "## {$title}\nPrompt: {$title} for Juan de la Krus, Filipino mythic fantasy RPG, clean readable game asset, warm tropical color palette, subtle sacred light motifs, hand-painted 2D illustration, transparent background where useful, optimized for browser UI, consistent proportions with the rest of the set.{$animation}\n\n";
        }
        return $base;
    }

    private function animationPrompt(string $name): string
    {
        if (str_contains($name, 'walk')) {
            return ' Animation deliverable: 6 to 8 frame walk cycle, alternating arms and legs, subtle body bob, loopable.';
        }

        if (str_contains($name, 'attack') || str_contains($name, 'slash') || str_contains($name, 'strike')) {
            return ' Animation deliverable: 4 to 6 frame attack action with anticipation, impact, and recovery frames.';
        }

        if (str_contains($name, 'hurt')) {
            return ' Animation deliverable: 3 to 4 frame hit reaction with readable recoil and recovery.';
        }

        if (str_contains($name, 'idle') || in_array($name, ['villager', 'merchant', 'barangay-captain', 'priest', 'elder', 'blacksmith'], true)) {
            return ' Animation deliverable: 4 to 6 frame idle loop with breathing, cloth movement, and a stable base pose.';
        }

        if (str_contains($name, 'defeated')) {
            return ' Animation deliverable: 4 to 6 frame defeated/fall pose ending in a clear non-combat silhouette.';
        }

        return '';
    }
}
