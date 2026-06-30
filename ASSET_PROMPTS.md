# Juan DeLa Krus Asset Prompts for ChatGPT Plus

These prompts are generated from the actual SVG files in `public/assets`.

This guide is currently focused on a step-by-step classic top-down RPG prototype. Juan uses real directional sprites instead of rotating one image: idle and walk each have up, down, left, and right SVG files.

Current SVG file count covered: 239
Grouped multi-variant subjects: 30
Individual one-off asset prompts: 115

How to use grouped prompts:
1. Copy the Step 1 reference prompt into ChatGPT Plus.
2. Generate or agree on one reference design.
3. Copy Step 2 and ask for every listed SVG.
4. Save each returned SVG into its target file.

Shared rules:
- Game title: Juan DeLa Krus
- Genre: Filipino fantasy top-down browser RPG
- Return valid raw SVG markup for SVG prompts.
- No external images, scripts, external CSS, or fonts.
- Embedded CSS inside SVG is allowed for animation.
- Use readable top-down silhouettes at small sizes.

# Grouped Character and Enemy Prompts

## Characters / Juan Variant Set

Covers these files:
- `public/assets/characters/juan-attack.svg`
- `public/assets/characters/juan-hurt.svg`
- `public/assets/characters/juan-idle.svg`
- `public/assets/characters/juan-walk.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Juan, the hero of Juan DeLa Krus.
Style: classic 2D top-down RPG map sprite reference, Filipino farmer-adventurer clothing, green tunic, warm brown boots, subtle glowing Krus ng Liwanag relic, readable overhead silhouette, simple shapes, plain light background.
Purpose: this reference will be used to create matching directional SVG sprites for north/up, south/down, west/left, and east/right movement.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Hurt, Idle, Walk.

Target files:
- public/assets/characters/juan-attack.svg
- public/assets/characters/juan-hurt.svg
- public/assets/characters/juan-idle.svg
- public/assets/characters/juan-walk.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Juan
Style: consistent chibi top-down RPG character sprite, Filipino farmer-adventurer fantasy clothing, readable overhead silhouette, warm sacred-light accents
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Characters / Juan Directional Movement Variant Set

Covers these files:
- `public/assets/characters/juan-idle-down.svg`
- `public/assets/characters/juan-idle-left.svg`
- `public/assets/characters/juan-idle-right.svg`
- `public/assets/characters/juan-idle-up.svg`
- `public/assets/characters/juan-walk-down.svg`
- `public/assets/characters/juan-walk-left.svg`
- `public/assets/characters/juan-walk-right.svg`
- `public/assets/characters/juan-walk-up.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Juan Directional Movement, the hero of Juan DeLa Krus.
Style: classic 2D top-down RPG map sprite reference, Filipino farmer-adventurer clothing, green tunic, warm brown boots, subtle glowing Krus ng Liwanag relic, readable overhead silhouette, simple shapes, plain light background.
Purpose: this reference will be used to create matching directional SVG sprites for north/up, south/down, west/left, and east/right movement.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Idle Down, Idle Left, Idle Right, Idle Up, Walk Down, Walk Left, Walk Right, Walk Up.

Target files:
- public/assets/characters/juan-idle-down.svg
- public/assets/characters/juan-idle-left.svg
- public/assets/characters/juan-idle-right.svg
- public/assets/characters/juan-idle-up.svg
- public/assets/characters/juan-walk-down.svg
- public/assets/characters/juan-walk-left.svg
- public/assets/characters/juan-walk-right.svg
- public/assets/characters/juan-walk-up.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Juan Directional Movement
Style: consistent chibi top-down RPG character sprite, Filipino farmer-adventurer fantasy clothing, readable overhead silhouette, warm sacred-light accents
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Directional sprites must redraw the head and body for the direction. Do not rotate a front-facing sprite upside down.
- Up/north should show Juan from behind/top of head and back of body.
- Down/south should show face and front of body.
- Left/west and right/east should show side/profile body poses.
- Walk variants should show a small step/bob animation for that direction.
- Idle variants should be calm standing poses for that direction.
```

## Enemies / Ancient Knight Variant Set

Covers these files:
- `public/assets/enemies/ancient-knight-attack.svg`
- `public/assets/enemies/ancient-knight-defeated.svg`
- `public/assets/enemies/ancient-knight-idle.svg`
- `public/assets/enemies/ancient-knight-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Ancient Knight, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/ancient-knight-attack.svg
- public/assets/enemies/ancient-knight-defeated.svg
- public/assets/enemies/ancient-knight-idle.svg
- public/assets/enemies/ancient-knight-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Ancient Knight
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Anino Variant Set

Covers these files:
- `public/assets/enemies/anino-attack.svg`
- `public/assets/enemies/anino-defeated.svg`
- `public/assets/enemies/anino-idle.svg`
- `public/assets/enemies/anino-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Anino, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/anino-attack.svg
- public/assets/enemies/anino-defeated.svg
- public/assets/enemies/anino-idle.svg
- public/assets/enemies/anino-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Anino
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Aswang Variant Set

Covers these files:
- `public/assets/enemies/aswang-attack.svg`
- `public/assets/enemies/aswang-defeated.svg`
- `public/assets/enemies/aswang-idle.svg`
- `public/assets/enemies/aswang-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Aswang, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/aswang-attack.svg
- public/assets/enemies/aswang-defeated.svg
- public/assets/enemies/aswang-idle.svg
- public/assets/enemies/aswang-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Aswang
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Bakunawa Variant Set

Covers these files:
- `public/assets/enemies/bakunawa-attack.svg`
- `public/assets/enemies/bakunawa-defeated.svg`
- `public/assets/enemies/bakunawa-idle.svg`
- `public/assets/enemies/bakunawa-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Bakunawa, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/bakunawa-attack.svg
- public/assets/enemies/bakunawa-defeated.svg
- public/assets/enemies/bakunawa-idle.svg
- public/assets/enemies/bakunawa-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Bakunawa
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Corrupted Duwende Variant Set

Covers these files:
- `public/assets/enemies/corrupted-duwende-attack.svg`
- `public/assets/enemies/corrupted-duwende-defeated.svg`
- `public/assets/enemies/corrupted-duwende-idle.svg`
- `public/assets/enemies/corrupted-duwende-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Corrupted Duwende, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/corrupted-duwende-attack.svg
- public/assets/enemies/corrupted-duwende-defeated.svg
- public/assets/enemies/corrupted-duwende-idle.svg
- public/assets/enemies/corrupted-duwende-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Corrupted Duwende
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Corrupted Priest Variant Set

Covers these files:
- `public/assets/enemies/corrupted-priest-attack.svg`
- `public/assets/enemies/corrupted-priest-defeated.svg`
- `public/assets/enemies/corrupted-priest-idle.svg`
- `public/assets/enemies/corrupted-priest-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Corrupted Priest, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/corrupted-priest-attack.svg
- public/assets/enemies/corrupted-priest-defeated.svg
- public/assets/enemies/corrupted-priest-idle.svg
- public/assets/enemies/corrupted-priest-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Corrupted Priest
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Corrupted Sirena Variant Set

Covers these files:
- `public/assets/enemies/corrupted-sirena-attack.svg`
- `public/assets/enemies/corrupted-sirena-defeated.svg`
- `public/assets/enemies/corrupted-sirena-idle.svg`
- `public/assets/enemies/corrupted-sirena-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Corrupted Sirena, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/corrupted-sirena-attack.svg
- public/assets/enemies/corrupted-sirena-defeated.svg
- public/assets/enemies/corrupted-sirena-idle.svg
- public/assets/enemies/corrupted-sirena-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Corrupted Sirena
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Dark Crow Variant Set

Covers these files:
- `public/assets/enemies/dark-crow-attack.svg`
- `public/assets/enemies/dark-crow-defeated.svg`
- `public/assets/enemies/dark-crow-idle.svg`
- `public/assets/enemies/dark-crow-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Dark Crow, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/dark-crow-attack.svg
- public/assets/enemies/dark-crow-defeated.svg
- public/assets/enemies/dark-crow-idle.svg
- public/assets/enemies/dark-crow-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Dark Crow
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Dark Guardian Variant Set

Covers these files:
- `public/assets/enemies/dark-guardian-attack.svg`
- `public/assets/enemies/dark-guardian-defeated.svg`
- `public/assets/enemies/dark-guardian-idle.svg`
- `public/assets/enemies/dark-guardian-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Dark Guardian, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/dark-guardian-attack.svg
- public/assets/enemies/dark-guardian-defeated.svg
- public/assets/enemies/dark-guardian-idle.svg
- public/assets/enemies/dark-guardian-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Dark Guardian
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Duwende Variant Set

Covers these files:
- `public/assets/enemies/duwende-attack.svg`
- `public/assets/enemies/duwende-defeated.svg`
- `public/assets/enemies/duwende-idle.svg`
- `public/assets/enemies/duwende-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Duwende, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/duwende-attack.svg
- public/assets/enemies/duwende-defeated.svg
- public/assets/enemies/duwende-idle.svg
- public/assets/enemies/duwende-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Duwende
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Fallen Kapre King Variant Set

Covers these files:
- `public/assets/enemies/fallen-kapre-king-attack.svg`
- `public/assets/enemies/fallen-kapre-king-defeated.svg`
- `public/assets/enemies/fallen-kapre-king-idle.svg`
- `public/assets/enemies/fallen-kapre-king-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Fallen Kapre King, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/fallen-kapre-king-attack.svg
- public/assets/enemies/fallen-kapre-king-defeated.svg
- public/assets/enemies/fallen-kapre-king-idle.svg
- public/assets/enemies/fallen-kapre-king-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Fallen Kapre King
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Forest Giant Variant Set

Covers these files:
- `public/assets/enemies/forest-giant-attack.svg`
- `public/assets/enemies/forest-giant-defeated.svg`
- `public/assets/enemies/forest-giant-idle.svg`
- `public/assets/enemies/forest-giant-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Forest Giant, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/forest-giant-attack.svg
- public/assets/enemies/forest-giant-defeated.svg
- public/assets/enemies/forest-giant-idle.svg
- public/assets/enemies/forest-giant-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Forest Giant
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Forest Wolf Variant Set

Covers these files:
- `public/assets/enemies/forest-wolf-attack.svg`
- `public/assets/enemies/forest-wolf-defeated.svg`
- `public/assets/enemies/forest-wolf-idle.svg`
- `public/assets/enemies/forest-wolf-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Forest Wolf, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/forest-wolf-attack.svg
- public/assets/enemies/forest-wolf-defeated.svg
- public/assets/enemies/forest-wolf-idle.svg
- public/assets/enemies/forest-wolf-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Forest Wolf
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Hari Ng Tikbalang Variant Set

Covers these files:
- `public/assets/enemies/hari-ng-tikbalang-attack.svg`
- `public/assets/enemies/hari-ng-tikbalang-defeated.svg`
- `public/assets/enemies/hari-ng-tikbalang-idle.svg`
- `public/assets/enemies/hari-ng-tikbalang-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Hari Ng Tikbalang, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/hari-ng-tikbalang-attack.svg
- public/assets/enemies/hari-ng-tikbalang-defeated.svg
- public/assets/enemies/hari-ng-tikbalang-idle.svg
- public/assets/enemies/hari-ng-tikbalang-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Hari Ng Tikbalang
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Kapre Variant Set

Covers these files:
- `public/assets/enemies/kapre-attack.svg`
- `public/assets/enemies/kapre-defeated.svg`
- `public/assets/enemies/kapre-idle.svg`
- `public/assets/enemies/kapre-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Kapre, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/kapre-attack.svg
- public/assets/enemies/kapre-defeated.svg
- public/assets/enemies/kapre-idle.svg
- public/assets/enemies/kapre-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Kapre
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Lord Sigbin Variant Set

Covers these files:
- `public/assets/enemies/lord-sigbin-attack.svg`
- `public/assets/enemies/lord-sigbin-defeated.svg`
- `public/assets/enemies/lord-sigbin-idle.svg`
- `public/assets/enemies/lord-sigbin-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Lord Sigbin, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/lord-sigbin-attack.svg
- public/assets/enemies/lord-sigbin-defeated.svg
- public/assets/enemies/lord-sigbin-idle.svg
- public/assets/enemies/lord-sigbin-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Lord Sigbin
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Manananggal Variant Set

Covers these files:
- `public/assets/enemies/manananggal-attack.svg`
- `public/assets/enemies/manananggal-defeated.svg`
- `public/assets/enemies/manananggal-idle.svg`
- `public/assets/enemies/manananggal-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Manananggal, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/manananggal-attack.svg
- public/assets/enemies/manananggal-defeated.svg
- public/assets/enemies/manananggal-idle.svg
- public/assets/enemies/manananggal-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Manananggal
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Queen Manananggal Variant Set

Covers these files:
- `public/assets/enemies/queen-manananggal-attack.svg`
- `public/assets/enemies/queen-manananggal-defeated.svg`
- `public/assets/enemies/queen-manananggal-idle.svg`
- `public/assets/enemies/queen-manananggal-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Queen Manananggal, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/queen-manananggal-attack.svg
- public/assets/enemies/queen-manananggal-defeated.svg
- public/assets/enemies/queen-manananggal-idle.svg
- public/assets/enemies/queen-manananggal-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Queen Manananggal
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Reyna Ng Sirena Variant Set

Covers these files:
- `public/assets/enemies/reyna-ng-sirena-attack.svg`
- `public/assets/enemies/reyna-ng-sirena-defeated.svg`
- `public/assets/enemies/reyna-ng-sirena-idle.svg`
- `public/assets/enemies/reyna-ng-sirena-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Reyna Ng Sirena, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/reyna-ng-sirena-attack.svg
- public/assets/enemies/reyna-ng-sirena-defeated.svg
- public/assets/enemies/reyna-ng-sirena-idle.svg
- public/assets/enemies/reyna-ng-sirena-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Reyna Ng Sirena
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / River Serpent Variant Set

Covers these files:
- `public/assets/enemies/river-serpent-attack.svg`
- `public/assets/enemies/river-serpent-defeated.svg`
- `public/assets/enemies/river-serpent-idle.svg`
- `public/assets/enemies/river-serpent-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for River Serpent, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/river-serpent-attack.svg
- public/assets/enemies/river-serpent-defeated.svg
- public/assets/enemies/river-serpent-idle.svg
- public/assets/enemies/river-serpent-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: River Serpent
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Shadow Spirit Variant Set

Covers these files:
- `public/assets/enemies/shadow-spirit-attack.svg`
- `public/assets/enemies/shadow-spirit-defeated.svg`
- `public/assets/enemies/shadow-spirit-idle.svg`
- `public/assets/enemies/shadow-spirit-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Shadow Spirit, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/shadow-spirit-attack.svg
- public/assets/enemies/shadow-spirit-defeated.svg
- public/assets/enemies/shadow-spirit-idle.svg
- public/assets/enemies/shadow-spirit-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Shadow Spirit
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Sigbin Variant Set

Covers these files:
- `public/assets/enemies/sigbin-attack.svg`
- `public/assets/enemies/sigbin-defeated.svg`
- `public/assets/enemies/sigbin-idle.svg`
- `public/assets/enemies/sigbin-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Sigbin, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/sigbin-attack.svg
- public/assets/enemies/sigbin-defeated.svg
- public/assets/enemies/sigbin-idle.svg
- public/assets/enemies/sigbin-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Sigbin
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Sirena Variant Set

Covers these files:
- `public/assets/enemies/sirena-attack.svg`
- `public/assets/enemies/sirena-defeated.svg`
- `public/assets/enemies/sirena-idle.svg`
- `public/assets/enemies/sirena-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Sirena, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/sirena-attack.svg
- public/assets/enemies/sirena-defeated.svg
- public/assets/enemies/sirena-idle.svg
- public/assets/enemies/sirena-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Sirena
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Tikbalang Variant Set

Covers these files:
- `public/assets/enemies/tikbalang-attack.svg`
- `public/assets/enemies/tikbalang-defeated.svg`
- `public/assets/enemies/tikbalang-idle.svg`
- `public/assets/enemies/tikbalang-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Tikbalang, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/tikbalang-attack.svg
- public/assets/enemies/tikbalang-defeated.svg
- public/assets/enemies/tikbalang-idle.svg
- public/assets/enemies/tikbalang-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Tikbalang
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Tikbalang Guardian Variant Set

Covers these files:
- `public/assets/enemies/tikbalang-guardian-attack.svg`
- `public/assets/enemies/tikbalang-guardian-defeated.svg`
- `public/assets/enemies/tikbalang-guardian-idle.svg`
- `public/assets/enemies/tikbalang-guardian-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Tikbalang Guardian, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/tikbalang-guardian-attack.svg
- public/assets/enemies/tikbalang-guardian-defeated.svg
- public/assets/enemies/tikbalang-guardian-idle.svg
- public/assets/enemies/tikbalang-guardian-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Tikbalang Guardian
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Tiyanak Variant Set

Covers these files:
- `public/assets/enemies/tiyanak-attack.svg`
- `public/assets/enemies/tiyanak-defeated.svg`
- `public/assets/enemies/tiyanak-idle.svg`
- `public/assets/enemies/tiyanak-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Tiyanak, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/tiyanak-attack.svg
- public/assets/enemies/tiyanak-defeated.svg
- public/assets/enemies/tiyanak-idle.svg
- public/assets/enemies/tiyanak-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Tiyanak
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Water Spirit Variant Set

Covers these files:
- `public/assets/enemies/water-spirit-attack.svg`
- `public/assets/enemies/water-spirit-defeated.svg`
- `public/assets/enemies/water-spirit-idle.svg`
- `public/assets/enemies/water-spirit-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Water Spirit, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/water-spirit-attack.svg
- public/assets/enemies/water-spirit-defeated.svg
- public/assets/enemies/water-spirit-idle.svg
- public/assets/enemies/water-spirit-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Water Spirit
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

## Enemies / Wild Aswang Variant Set

Covers these files:
- `public/assets/enemies/wild-aswang-attack.svg`
- `public/assets/enemies/wild-aswang-defeated.svg`
- `public/assets/enemies/wild-aswang-idle.svg`
- `public/assets/enemies/wild-aswang-portrait.svg`

### Step 1 Reference Image Prompt

```text
Generate one top-down reference image for Wild Aswang, a Filipino folklore enemy in Juan DeLa Krus.
Style: classic 2D top-down RPG monster sprite reference, distinct overhead silhouette, readable face direction, corruption accents, simple shapes, plain light background.
Purpose: this reference will be used to create matching idle, attack, defeated, and portrait SVG variants for map ambushes and turn-based battles.
```

### Step 2 SVG Variant Prompt

```text
Use the reference image above as the single source of truth for the design. Create matching SVG files for these variants: Attack, Defeated, Idle, Portrait.

Target files:
- public/assets/enemies/wild-aswang-attack.svg
- public/assets/enemies/wild-aswang-defeated.svg
- public/assets/enemies/wild-aswang-idle.svg
- public/assets/enemies/wild-aswang-portrait.svg

Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Base subject: Wild Aswang
Style: consistent top-down Filipino folklore monster sprite, distinct overhead silhouette, corruption accents, readable field and battle UI shape
Canvas for each SVG: 128x128 viewBox
Background for each SVG: transparent background

Variant requirements:
- Return SVG markup for every target file listed.
- Label each returned SVG with its filename before the SVG code.
- Each SVG must start with `<svg` and end with `</svg>`.
- Do not use external images or external CSS.
- Embedded CSS inside each SVG is allowed for animation.
- Use inline SVG shapes only.
- Keep proportions, colors, silhouette, and base alignment consistent across all variants.
- Make each file readable at 32x32.
- Idle variants should be calm standby poses, not attacking.
- Attack variants should include strong but brief attack or skill motion.
- Defeated variants should clearly read as non-combat.
- Portrait variants should focus on head/upper body for battle UI.
```

# Individual Asset Prompts

## Effects / Corruption Spread

Target file: `public/assets/effects/corruption-spread.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Corruption Spread
Target path: public/assets/effects/corruption-spread.svg
Suggested filename: corruption-spread.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Critical Hit

Target file: `public/assets/effects/critical-hit.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Critical Hit
Target path: public/assets/effects/critical-hit.svg
Suggested filename: critical-hit.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Dust

Target file: `public/assets/effects/dust.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Dust
Target path: public/assets/effects/dust.svg
Suggested filename: dust.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Eclipse Shadow

Target file: `public/assets/effects/eclipse-shadow.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Eclipse Shadow
Target path: public/assets/effects/eclipse-shadow.svg
Suggested filename: eclipse-shadow.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Explosion

Target file: `public/assets/effects/explosion.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Explosion
Target path: public/assets/effects/explosion.svg
Suggested filename: explosion.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Fire

Target file: `public/assets/effects/fire.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Fire
Target path: public/assets/effects/fire.svg
Suggested filename: fire.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Healing

Target file: `public/assets/effects/healing.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Healing
Target path: public/assets/effects/healing.svg
Suggested filename: healing.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Light Beam

Target file: `public/assets/effects/light-beam.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Light Beam
Target path: public/assets/effects/light-beam.svg
Suggested filename: light-beam.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Lightning

Target file: `public/assets/effects/lightning.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Lightning
Target path: public/assets/effects/lightning.svg
Suggested filename: lightning.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Seal Restored

Target file: `public/assets/effects/seal-restored.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Seal Restored
Target path: public/assets/effects/seal-restored.svg
Suggested filename: seal-restored.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Shield Animation

Target file: `public/assets/effects/shield-animation.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Shield Animation
Target path: public/assets/effects/shield-animation.svg
Suggested filename: shield-animation.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Smoke

Target file: `public/assets/effects/smoke.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Smoke
Target path: public/assets/effects/smoke.svg
Suggested filename: smoke.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Effects / Sword Slash

Target file: `public/assets/effects/sword-slash.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Sword Slash
Target path: public/assets/effects/sword-slash.svg
Suggested filename: sword-slash.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: lightweight battle effect overlay, simple vector shapes, animated with embedded CSS when useful
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Use embedded CSS animation if useful for pulse, smoke, flame, lightning, or impact motion.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Anting Anting

Target file: `public/assets/equipment/anting-anting.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Anting Anting
Target path: public/assets/equipment/anting-anting.svg
Suggested filename: anting-anting.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Armor Of The Bayani

Target file: `public/assets/equipment/armor-of-the-bayani.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Armor Of The Bayani
Target path: public/assets/equipment/armor-of-the-bayani.svg
Suggested filename: armor-of-the-bayani.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Bamboo Shield

Target file: `public/assets/equipment/bamboo-shield.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Bamboo Shield
Target path: public/assets/equipment/bamboo-shield.svg
Suggested filename: bamboo-shield.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Barong

Target file: `public/assets/equipment/barong.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Barong
Target path: public/assets/equipment/barong.svg
Suggested filename: barong.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Bow

Target file: `public/assets/equipment/bow.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Bow
Target path: public/assets/equipment/bow.svg
Suggested filename: bow.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Cross Relic

Target file: `public/assets/equipment/cross-relic.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Cross Relic
Target path: public/assets/equipment/cross-relic.svg
Suggested filename: cross-relic.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Kampilan Ng Liwanag

Target file: `public/assets/equipment/kampilan-ng-liwanag.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Kampilan Ng Liwanag
Target path: public/assets/equipment/kampilan-ng-liwanag.svg
Suggested filename: kampilan-ng-liwanag.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Kampilan

Target file: `public/assets/equipment/kampilan.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Kampilan
Target path: public/assets/equipment/kampilan.svg
Suggested filename: kampilan.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Lantern Of Faith

Target file: `public/assets/equipment/lantern-of-faith.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Lantern Of Faith
Target path: public/assets/equipment/lantern-of-faith.svg
Suggested filename: lantern-of-faith.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Leather Armor

Target file: `public/assets/equipment/leather-armor.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Leather Armor
Target path: public/assets/equipment/leather-armor.svg
Suggested filename: leather-armor.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Rosary Of Hope

Target file: `public/assets/equipment/rosary-of-hope.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Rosary Of Hope
Target path: public/assets/equipment/rosary-of-hope.svg
Suggested filename: rosary-of-hope.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Sacred Robe

Target file: `public/assets/equipment/sacred-robe.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Sacred Robe
Target path: public/assets/equipment/sacred-robe.svg
Suggested filename: sacred-robe.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Salakot Of The Pilgrim

Target file: `public/assets/equipment/salakot-of-the-pilgrim.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Salakot Of The Pilgrim
Target path: public/assets/equipment/salakot-of-the-pilgrim.svg
Suggested filename: salakot-of-the-pilgrim.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Salakot

Target file: `public/assets/equipment/salakot.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Salakot
Target path: public/assets/equipment/salakot.svg
Suggested filename: salakot.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Shield Of Saint Michael

Target file: `public/assets/equipment/shield-of-saint-michael.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Shield Of Saint Michael
Target path: public/assets/equipment/shield-of-saint-michael.svg
Suggested filename: shield-of-saint-michael.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Equipment / Spear

Target file: `public/assets/equipment/spear.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Spear
Target path: public/assets/equipment/spear.svg
Suggested filename: spear.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG equipment icon, bold silhouette, subtle sacred-light accents, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Armor

Target file: `public/assets/icons/armor.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Armor
Target path: public/assets/icons/armor.svg
Suggested filename: armor.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Coconut Potion

Target file: `public/assets/icons/coconut-potion.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Coconut Potion
Target path: public/assets/icons/coconut-potion.svg
Suggested filename: coconut-potion.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Cross Fragment

Target file: `public/assets/icons/cross-fragment.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Cross Fragment
Target path: public/assets/icons/cross-fragment.svg
Suggested filename: cross-fragment.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Gold

Target file: `public/assets/icons/gold.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Gold
Target path: public/assets/icons/gold.svg
Suggested filename: gold.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Helmet

Target file: `public/assets/icons/helmet.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Helmet
Target path: public/assets/icons/helmet.svg
Suggested filename: helmet.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Hope

Target file: `public/assets/icons/hope.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Hope
Target path: public/assets/icons/hope.svg
Suggested filename: hope.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Key

Target file: `public/assets/icons/key.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Key
Target path: public/assets/icons/key.svg
Suggested filename: key.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Krus Ng Liwanag

Target file: `public/assets/icons/krus-ng-liwanag.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Krus Ng Liwanag
Target path: public/assets/icons/krus-ng-liwanag.svg
Suggested filename: krus-ng-liwanag.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Material

Target file: `public/assets/icons/material.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Material
Target path: public/assets/icons/material.svg
Suggested filename: material.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Potion

Target file: `public/assets/icons/potion.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Potion
Target path: public/assets/icons/potion.svg
Suggested filename: potion.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Quest Item

Target file: `public/assets/icons/quest-item.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Quest Item
Target path: public/assets/icons/quest-item.svg
Suggested filename: quest-item.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Relic

Target file: `public/assets/icons/relic.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Relic
Target path: public/assets/icons/relic.svg
Suggested filename: relic.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Reputation

Target file: `public/assets/icons/reputation.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Reputation
Target path: public/assets/icons/reputation.svg
Suggested filename: reputation.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Scroll

Target file: `public/assets/icons/scroll.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Scroll
Target path: public/assets/icons/scroll.svg
Suggested filename: scroll.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Shield

Target file: `public/assets/icons/shield.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Shield
Target path: public/assets/icons/shield.svg
Suggested filename: shield.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Skill Book

Target file: `public/assets/icons/skill-book.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Skill Book
Target path: public/assets/icons/skill-book.svg
Suggested filename: skill-book.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Treasure Chest

Target file: `public/assets/icons/treasure-chest.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Treasure Chest
Target path: public/assets/icons/treasure-chest.svg
Suggested filename: treasure-chest.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Trust

Target file: `public/assets/icons/trust.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Trust
Target path: public/assets/icons/trust.svg
Suggested filename: trust.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Icons / Weapon

Target file: `public/assets/icons/weapon.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Weapon
Target path: public/assets/icons/weapon.svg
Suggested filename: weapon.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG inventory icon, bold silhouette, simple vector shapes, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Logo / Juan De La Krus Logo

Target file: `public/assets/logo/juan-de-la-krus-logo.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Juan De La Krus Logo
Target path: public/assets/logo/juan-de-la-krus-logo.svg
Suggested filename: juan-de-la-krus-logo.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy RPG logo, readable title text, carved wood and sacred-light motif
Canvas: 420x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Include readable title text exactly: Juan DeLa Krus.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Altar

Target file: `public/assets/maps/altar.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Altar
Target path: public/assets/maps/altar.svg
Suggested filename: altar.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Ancient Spanish Ruins

Target file: `public/assets/maps/ancient-spanish-ruins.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Ancient Spanish Ruins
Target path: public/assets/maps/ancient-spanish-ruins.svg
Suggested filename: ancient-spanish-ruins.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Bakunawa Cave

Target file: `public/assets/maps/bakunawa-cave.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Bakunawa Cave
Target path: public/assets/maps/bakunawa-cave.svg
Suggested filename: bakunawa-cave.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Balete Forest

Target file: `public/assets/maps/balete-forest.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Balete Forest
Target path: public/assets/maps/balete-forest.svg
Suggested filename: balete-forest.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Balete Tree

Target file: `public/assets/maps/balete-tree.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Balete Tree
Target path: public/assets/maps/balete-tree.svg
Suggested filename: balete-tree.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Barangay San Isidro

Target file: `public/assets/maps/barangay-san-isidro.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Barangay San Isidro
Target path: public/assets/maps/barangay-san-isidro.svg
Suggested filename: barangay-san-isidro.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Barrel

Target file: `public/assets/maps/barrel.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Barrel
Target path: public/assets/maps/barrel.svg
Suggested filename: barrel.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Broken Chapel

Target file: `public/assets/maps/broken-chapel.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Broken Chapel
Target path: public/assets/maps/broken-chapel.svg
Suggested filename: broken-chapel.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Campfire

Target file: `public/assets/maps/campfire.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Campfire
Target path: public/assets/maps/campfire.svg
Suggested filename: campfire.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Crate

Target file: `public/assets/maps/crate.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Crate
Target path: public/assets/maps/crate.svg
Suggested filename: crate.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Cross Monument

Target file: `public/assets/maps/cross-monument.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Cross Monument
Target path: public/assets/maps/cross-monument.svg
Suggested filename: cross-monument.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Diwata Shrine

Target file: `public/assets/maps/diwata-shrine.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Diwata Shrine
Target path: public/assets/maps/diwata-shrine.svg
Suggested filename: diwata-shrine.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Enchanted River

Target file: `public/assets/maps/enchanted-river.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Enchanted River
Target path: public/assets/maps/enchanted-river.svg
Suggested filename: enchanted-river.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Forgotten Kingdom

Target file: `public/assets/maps/forgotten-kingdom.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Forgotten Kingdom
Target path: public/assets/maps/forgotten-kingdom.svg
Suggested filename: forgotten-kingdom.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Heart Of Darkness

Target file: `public/assets/maps/heart-of-darkness.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Heart Of Darkness
Target path: public/assets/maps/heart-of-darkness.svg
Suggested filename: heart-of-darkness.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Lantern

Target file: `public/assets/maps/lantern.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Lantern
Target path: public/assets/maps/lantern.svg
Suggested filename: lantern.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Market Stall

Target file: `public/assets/maps/market-stall.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Market Stall
Target path: public/assets/maps/market-stall.svg
Suggested filename: market-stall.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Marketplace

Target file: `public/assets/maps/marketplace.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Marketplace
Target path: public/assets/maps/marketplace.svg
Suggested filename: marketplace.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Midnight Barrios

Target file: `public/assets/maps/midnight-barrios.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Midnight Barrios
Target path: public/assets/maps/midnight-barrios.svg
Suggested filename: midnight-barrios.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Moonless Coast

Target file: `public/assets/maps/moonless-coast.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Moonless Coast
Target path: public/assets/maps/moonless-coast.svg
Suggested filename: moonless-coast.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Mount Makiling

Target file: `public/assets/maps/mount-makiling.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Mount Makiling
Target path: public/assets/maps/mount-makiling.svg
Suggested filename: mount-makiling.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Old Spanish Church

Target file: `public/assets/maps/old-spanish-church.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Old Spanish Church
Target path: public/assets/maps/old-spanish-church.svg
Suggested filename: old-spanish-church.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Silent River

Target file: `public/assets/maps/silent-river.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Silent River
Target path: public/assets/maps/silent-river.svg
Suggested filename: silent-river.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Stone Ruin

Target file: `public/assets/maps/stone-ruin.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Stone Ruin
Target path: public/assets/maps/stone-ruin.svg
Suggested filename: stone-ruin.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Underground Sanctuary

Target file: `public/assets/maps/underground-sanctuary.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Underground Sanctuary
Target path: public/assets/maps/underground-sanctuary.svg
Suggested filename: underground-sanctuary.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Maps / Wooden Signpost

Target file: `public/assets/maps/wooden-signpost.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Wooden Signpost
Target path: public/assets/maps/wooden-signpost.svg
Suggested filename: wooden-signpost.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: top-down walkable RPG map card, paths, landmarks, encounter zones, Filipino fantasy atmosphere
Canvas: 256x160 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a top-down walkable RPG map card with paths, encounter zones, landmarks, and clear composition.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Npc / Barangay Captain

Target file: `public/assets/npc/barangay-captain.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Barangay Captain
Target path: public/assets/npc/barangay-captain.svg
Suggested filename: barangay-captain.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: consistent chibi top-down RPG NPC sprite, Filipino barangay fantasy clothing, readable role silhouette, warm approachable colors
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Npc / Blacksmith

Target file: `public/assets/npc/blacksmith.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Blacksmith
Target path: public/assets/npc/blacksmith.svg
Suggested filename: blacksmith.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: consistent chibi top-down RPG NPC sprite, Filipino barangay fantasy clothing, readable role silhouette, warm approachable colors
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Npc / Elder

Target file: `public/assets/npc/elder.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Elder
Target path: public/assets/npc/elder.svg
Suggested filename: elder.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: consistent chibi top-down RPG NPC sprite, Filipino barangay fantasy clothing, readable role silhouette, warm approachable colors
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Npc / Merchant

Target file: `public/assets/npc/merchant.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Merchant
Target path: public/assets/npc/merchant.svg
Suggested filename: merchant.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: consistent chibi top-down RPG NPC sprite, Filipino barangay fantasy clothing, readable role silhouette, warm approachable colors
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Npc / Priest

Target file: `public/assets/npc/priest.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Priest
Target path: public/assets/npc/priest.svg
Suggested filename: priest.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: consistent chibi top-down RPG NPC sprite, Filipino barangay fantasy clothing, readable role silhouette, warm approachable colors
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Npc / Villager

Target file: `public/assets/npc/villager.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Villager
Target path: public/assets/npc/villager.svg
Suggested filename: villager.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: consistent chibi top-down RPG NPC sprite, Filipino barangay fantasy clothing, readable role silhouette, warm approachable colors
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Bayani Slash

Target file: `public/assets/skills/bayani-slash.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Bayani Slash
Target path: public/assets/skills/bayani-slash.svg
Suggested filename: bayani-slash.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Cleansing Flame

Target file: `public/assets/skills/cleansing-flame.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Cleansing Flame
Target path: public/assets/skills/cleansing-flame.svg
Suggested filename: cleansing-flame.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Divine Protection

Target file: `public/assets/skills/divine-protection.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Divine Protection
Target path: public/assets/skills/divine-protection.svg
Suggested filename: divine-protection.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Diwata Heal

Target file: `public/assets/skills/diwata-heal.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Diwata Heal
Target path: public/assets/skills/diwata-heal.svg
Suggested filename: diwata-heal.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Holy Strike

Target file: `public/assets/skills/holy-strike.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Holy Strike
Target path: public/assets/skills/holy-strike.svg
Suggested filename: holy-strike.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Kulog Burst

Target file: `public/assets/skills/kulog-burst.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Kulog Burst
Target path: public/assets/skills/kulog-burst.svg
Suggested filename: kulog-burst.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Light Of The Krus

Target file: `public/assets/skills/light-of-the-krus.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Light Of The Krus
Target path: public/assets/skills/light-of-the-krus.svg
Suggested filename: light-of-the-krus.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Skills / Shield Of Faith

Target file: `public/assets/skills/shield-of-faith.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Shield Of Faith
Target path: public/assets/skills/shield-of-faith.svg
Suggested filename: shield-of-faith.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: clean RPG skill icon, magical action symbolism, light-versus-darkness contrast, readable at 32x32
Canvas: 128x128 viewBox
Background: transparent background

Asset-specific direction:
- Draw a centered icon with a strong silhouette readable at 32x32.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Bandit Ambush

Target file: `public/assets/ui/bandit-ambush.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Bandit Ambush
Target path: public/assets/ui/bandit-ambush.svg
Suggested filename: bandit-ambush.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Barangay Festival

Target file: `public/assets/ui/barangay-festival.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Barangay Festival
Target path: public/assets/ui/barangay-festival.svg
Suggested filename: barangay-festival.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Button

Target file: `public/assets/ui/button.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Button
Target path: public/assets/ui/button.svg
Suggested filename: button.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Dialog Box

Target file: `public/assets/ui/dialog-box.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Dialog Box
Target path: public/assets/ui/dialog-box.svg
Suggested filename: dialog-box.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Earthquake

Target file: `public/assets/ui/earthquake.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Earthquake
Target path: public/assets/ui/earthquake.svg
Suggested filename: earthquake.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Eclipse

Target file: `public/assets/ui/eclipse.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Eclipse
Target path: public/assets/ui/eclipse.svg
Suggested filename: eclipse.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Equipment Slot

Target file: `public/assets/ui/equipment-slot.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Equipment Slot
Target path: public/assets/ui/equipment-slot.svg
Suggested filename: equipment-slot.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Full Moon

Target file: `public/assets/ui/full-moon.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Full Moon
Target path: public/assets/ui/full-moon.svg
Suggested filename: full-moon.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Gold Icon

Target file: `public/assets/ui/gold-icon.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Gold Icon
Target path: public/assets/ui/gold-icon.svg
Suggested filename: gold-icon.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Harvest Season

Target file: `public/assets/ui/harvest-season.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Harvest Season
Target path: public/assets/ui/harvest-season.svg
Suggested filename: harvest-season.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Health Bar

Target file: `public/assets/ui/health-bar.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Health Bar
Target path: public/assets/ui/health-bar.svg
Suggested filename: health-bar.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Inventory Slot

Target file: `public/assets/ui/inventory-slot.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Inventory Slot
Target path: public/assets/ui/inventory-slot.svg
Suggested filename: inventory-slot.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Loading Screen

Target file: `public/assets/ui/loading-screen.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Loading Screen
Target path: public/assets/ui/loading-screen.svg
Suggested filename: loading-screen.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Mana Bar

Target file: `public/assets/ui/mana-bar.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Mana Bar
Target path: public/assets/ui/mana-bar.svg
Suggested filename: mana-bar.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Monster Invasion

Target file: `public/assets/ui/monster-invasion.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Monster Invasion
Target path: public/assets/ui/monster-invasion.svg
Suggested filename: monster-invasion.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Parchment Window

Target file: `public/assets/ui/parchment-window.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Parchment Window
Target path: public/assets/ui/parchment-window.svg
Suggested filename: parchment-window.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Pilgrimage

Target file: `public/assets/ui/pilgrimage.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Pilgrimage
Target path: public/assets/ui/pilgrimage.svg
Suggested filename: pilgrimage.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Quest Icon

Target file: `public/assets/ui/quest-icon.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Quest Icon
Target path: public/assets/ui/quest-icon.svg
Suggested filename: quest-icon.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Scroll Panel

Target file: `public/assets/ui/scroll-panel.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Scroll Panel
Target path: public/assets/ui/scroll-panel.svg
Suggested filename: scroll-panel.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Shop Interface

Target file: `public/assets/ui/shop-interface.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Shop Interface
Target path: public/assets/ui/shop-interface.svg
Suggested filename: shop-interface.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Skill Tree Node

Target file: `public/assets/ui/skill-tree-node.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Skill Tree Node
Target path: public/assets/ui/skill-tree-node.svg
Suggested filename: skill-tree-node.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Tooltip Window

Target file: `public/assets/ui/tooltip-window.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Tooltip Window
Target path: public/assets/ui/tooltip-window.svg
Suggested filename: tooltip-window.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Typhoon

Target file: `public/assets/ui/typhoon.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Typhoon
Target path: public/assets/ui/typhoon.svg
Suggested filename: typhoon.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Wandering Merchant

Target file: `public/assets/ui/wandering-merchant.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Wandering Merchant
Target path: public/assets/ui/wandering-merchant.svg
Suggested filename: wandering-merchant.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Wooden Frame

Target file: `public/assets/ui/wooden-frame.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Wooden Frame
Target path: public/assets/ui/wooden-frame.svg
Suggested filename: wooden-frame.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

## Ui / Xp Bar

Target file: `public/assets/ui/xp-bar.svg`

```text
Create a lightweight SVG game asset as raw SVG code only.

Asset: Xp Bar
Target path: public/assets/ui/xp-bar.svg
Suggested filename: xp-bar.svg
Game: Juan DeLa Krus, Filipino fantasy top-down browser RPG
Style: fantasy UI component, parchment, carved wood, warm gold, subtle Baybayin-inspired border motifs
Canvas: 128x128 viewBox
Background: simple filled background appropriate for the asset

Asset-specific direction:
- Draw a reusable top-down RPG UI component with parchment, wood, warm gold, and simple decorative motifs.
- Keep the asset visually consistent with the Juan DeLa Krus placeholder set.

Requirements:
- Return only valid SVG markup.
- Do not use Markdown.
- Do not explain the SVG.
- Do not use external images or external CSS.
- Embedded CSS inside the SVG is allowed.
- Use inline shapes only.
- Keep file size small.
- Center the asset inside the viewBox.
```

# Tiled Map Image and Planning Prompts

Use these prompts in two steps inside ChatGPT Plus. For Step 1, start a fresh chat in image generation mode if possible, paste only the Step 1 prompt text, and do not include Markdown code fences. After the image is generated, paste Step 2 in the same chat and ask ChatGPT to use that image as the reference for a Tiled planning document.

Recommended Tiled setup for all maps:
- Tile size: 48x48
- Prototype map size: 54 columns x 38 rows
- Layers: Ground, Paths, Terrain_Detail, Buildings, Objects, Collision, NPC_Spawn, Enemy_Spawn, Transitions, Notes
- Collision values: 0 = walkable, 1 = blocked, 2 = water/hazard, 3 = transition/door, 4 = encounter grass/zone

## Tiled Map / Barangay San Isidro

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Barangay San Isidro
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Peaceful starting barangay hub with homes, rice paths, chapel access, plaza, NPC gathering spots, and safe routes.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Barangay San Isidro
Suggested Tiled filename: resources/maps/barangay-san-isidro.tmj
Suggested exported JSON filename: public/assets/maps/barangay-san-isidro.json
Suggested preview image filename: public/assets/maps/barangay-san-isidro.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Peaceful starting barangay hub with homes, rice paths, chapel access, plaza, NPC gathering spots, and safe routes.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Broken Chapel

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Broken Chapel
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Storm-damaged chapel area where Juan receives the Krus ng Liwanag; broken cross, pew debris, lanterns, sacred courtyard.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Broken Chapel
Suggested Tiled filename: resources/maps/broken-chapel.tmj
Suggested exported JSON filename: public/assets/maps/broken-chapel.json
Suggested preview image filename: public/assets/maps/broken-chapel.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Storm-damaged chapel area where Juan receives the Krus ng Liwanag; broken cross, pew debris, lanterns, sacred courtyard.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Balete Forest

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Balete Forest
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Ancient corrupted forest with balete trees, winding trails, roots, rocks, hidden shrine, and monster ambush grass.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Balete Forest
Suggested Tiled filename: resources/maps/balete-forest.tmj
Suggested exported JSON filename: public/assets/maps/balete-forest.json
Suggested preview image filename: public/assets/maps/balete-forest.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Ancient corrupted forest with balete trees, winding trails, roots, rocks, hidden shrine, and monster ambush grass.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Enchanted River

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Enchanted River
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Blue mystical river map with banks, bridges, fishing spots, sirena encounter water, reeds, and shallow crossings.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Enchanted River
Suggested Tiled filename: resources/maps/enchanted-river.tmj
Suggested exported JSON filename: public/assets/maps/enchanted-river.json
Suggested preview image filename: public/assets/maps/enchanted-river.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Blue mystical river map with banks, bridges, fishing spots, sirena encounter water, reeds, and shallow crossings.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Silent River

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Silent River
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Darker river bend with black water corruption, broken docks, serpent encounter zones, fallen trees, and blocked river edges.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Silent River
Suggested Tiled filename: resources/maps/silent-river.tmj
Suggested exported JSON filename: public/assets/maps/silent-river.json
Suggested preview image filename: public/assets/maps/silent-river.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Darker river bend with black water corruption, broken docks, serpent encounter zones, fallen trees, and blocked river edges.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Mount Makiling

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Mount Makiling
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Mountain trail with cliffs, switchbacks, giant trees, kapre encounter clearings, boulders, and shrine transition points.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Mount Makiling
Suggested Tiled filename: resources/maps/mount-makiling.tmj
Suggested exported JSON filename: public/assets/maps/mount-makiling.json
Suggested preview image filename: public/assets/maps/mount-makiling.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Mountain trail with cliffs, switchbacks, giant trees, kapre encounter clearings, boulders, and shrine transition points.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Diwata Shrine

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Diwata Shrine
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Sacred mountain shrine hub with altar, healing pool, lanterns, gardens, non-hostile NPC paths, and protected boundaries.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Diwata Shrine
Suggested Tiled filename: resources/maps/diwata-shrine.tmj
Suggested exported JSON filename: public/assets/maps/diwata-shrine.json
Suggested preview image filename: public/assets/maps/diwata-shrine.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Sacred mountain shrine hub with altar, healing pool, lanterns, gardens, non-hostile NPC paths, and protected boundaries.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Midnight Barrios

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Midnight Barrios
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Night village defense map with houses, fences, torches, rooftops, raid lanes, barricades, and Manananggal approach zones.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Midnight Barrios
Suggested Tiled filename: resources/maps/midnight-barrios.tmj
Suggested exported JSON filename: public/assets/maps/midnight-barrios.json
Suggested preview image filename: public/assets/maps/midnight-barrios.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Night village defense map with houses, fences, torches, rooftops, raid lanes, barricades, and Manananggal approach zones.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Old Spanish Church

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Old Spanish Church
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Old stone church and cemetery ruins with walls, grave paths, bell tower debris, interior transition, and corrupted zones.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Old Spanish Church
Suggested Tiled filename: resources/maps/old-spanish-church.tmj
Suggested exported JSON filename: public/assets/maps/old-spanish-church.json
Suggested preview image filename: public/assets/maps/old-spanish-church.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Old stone church and cemetery ruins with walls, grave paths, bell tower debris, interior transition, and corrupted zones.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Ancient Spanish Ruins

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Ancient Spanish Ruins
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Ruined colonial fort/mission grounds with archways, rubble, courtyards, knight patrol paths, and blocked walls.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Ancient Spanish Ruins
Suggested Tiled filename: resources/maps/ancient-spanish-ruins.tmj
Suggested exported JSON filename: public/assets/maps/ancient-spanish-ruins.json
Suggested preview image filename: public/assets/maps/ancient-spanish-ruins.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Ruined colonial fort/mission grounds with archways, rubble, courtyards, knight patrol paths, and blocked walls.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Forgotten Kingdom

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Forgotten Kingdom
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Buried ancient kingdom map with old roads, collapsed halls, sigbin lairs, pillars, sealed doors, and lore chambers.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Forgotten Kingdom
Suggested Tiled filename: resources/maps/forgotten-kingdom.tmj
Suggested exported JSON filename: public/assets/maps/forgotten-kingdom.json
Suggested preview image filename: public/assets/maps/forgotten-kingdom.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Buried ancient kingdom map with old roads, collapsed halls, sigbin lairs, pillars, sealed doors, and lore chambers.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Bakunawa Cave

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Bakunawa Cave
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Moonlit cave dungeon with water pools, crystals, lava/cracks, serpent arena route, narrow tunnels, and boss chamber.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Bakunawa Cave
Suggested Tiled filename: resources/maps/bakunawa-cave.tmj
Suggested exported JSON filename: public/assets/maps/bakunawa-cave.json
Suggested preview image filename: public/assets/maps/bakunawa-cave.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Moonlit cave dungeon with water pools, crystals, lava/cracks, serpent arena route, narrow tunnels, and boss chamber.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Moonless Coast

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Moonless Coast
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Stormy coastal staging map with beach, docks, boats, waves as collision, ally camp, cliffs, and invasion lanes.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Moonless Coast
Suggested Tiled filename: resources/maps/moonless-coast.tmj
Suggested exported JSON filename: public/assets/maps/moonless-coast.json
Suggested preview image filename: public/assets/maps/moonless-coast.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Stormy coastal staging map with beach, docks, boats, waves as collision, ally camp, cliffs, and invasion lanes.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Heart of Darkness

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Heart of Darkness
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Final corrupted sanctuary approach with shadow veins, broken seals, temptation chambers, narrow bridges, and dark hazard zones.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Heart of Darkness
Suggested Tiled filename: resources/maps/heart-of-darkness.tmj
Suggested exported JSON filename: public/assets/maps/heart-of-darkness.json
Suggested preview image filename: public/assets/maps/heart-of-darkness.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Final corrupted sanctuary approach with shadow veins, broken seals, temptation chambers, narrow bridges, and dark hazard zones.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Underground Sanctuary

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Underground Sanctuary
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Ancient underground seal chamber with seven cross pedestals, circular paths, pillars, boss arena, and ritual barriers.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Underground Sanctuary
Suggested Tiled filename: resources/maps/underground-sanctuary.tmj
Suggested exported JSON filename: public/assets/maps/underground-sanctuary.json
Suggested preview image filename: public/assets/maps/underground-sanctuary.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Ancient underground seal chamber with seven cross pedestals, circular paths, pillars, boss arena, and ritual barriers.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

## Tiled Map / Marketplace

### Step 1 Image Reference Prompt

```text
Use image generation to draw one original overhead full-map concept image for a classic handheld Filipino fantasy RPG.

Map name: Marketplace
Game: Juan DeLa Krus
Tile size inspiration: 48x48
Map shape: 54 columns x 38 rows
Style: classic handheld top-down 2D RPG map, readable tile-based layout, warm Filipino fantasy atmosphere, clear paths, clear boundaries, practical for recreating in Tiled
Map concept: Safe trade hub with stalls, blacksmith, merchant lanes, crates, barrels, shop counters, NPC paths, and blocked stall interiors.

Art direction:
- Top-down view only.
- No UI.
- No text labels.
- No characters blocking the map layout.
- Make roads, paths, buildings, trees, rocks, water, fences, entrances, and landmarks easy to identify.
- Include enough open walking space for a camera centered around Juan.
- Include obvious collision objects such as trees, rocks, buildings, walls, fences, water, cliffs, stalls, ruins, or altars where appropriate.
- Keep the composition practical for a browser RPG with clear tile-like paths and object placement.
- This is concept art for a game map, not a final game asset.
- Generate only the image. Do not write a Tiled planning document in this step.
```

### Step 2 Tiled Planning Prompt

```text
Using the generated reference image above as the layout reference, create a Tiled Map Editor implementation plan for Juan DeLa Krus. Match the visible landmarks, paths, blockers, and transitions from the image as closely as practical.

Map name: Marketplace
Suggested Tiled filename: resources/maps/marketplace.tmj
Suggested exported JSON filename: public/assets/maps/marketplace.json
Suggested preview image filename: public/assets/maps/marketplace.png
Tile size: 48x48
Map size: 54 columns x 38 rows
Game style: classic handheld top-down Filipino fantasy RPG
Map concept: Safe trade hub with stalls, blacksmith, merchant lanes, crates, barrels, shop counters, NPC paths, and blocked stall interiors.

Output the following:
1. A clear top-down visual layout description that matches the reference image.
2. A coordinate-based rough layout using tile coordinates, for example: chapel at x=24-30 y=8-14.
3. Tiled layers to create:
   - Ground
   - Paths
   - Terrain_Detail
   - Buildings
   - Objects
   - Collision
   - NPC_Spawn
   - Enemy_Spawn
   - Transitions
   - Notes
4. Collision plan using these values:
   - 0 = walkable
   - 1 = blocked
   - 2 = water/hazard
   - 3 = transition/door
   - 4 = encounter grass/zone
5. List every object that should block movement: trees, rocks, boulders, buildings, fences, cliffs, rivers, walls, ruins, stalls, altars, or similar.
6. NPC spawn points with coordinates and purpose.
7. Enemy spawn or ambush zones with coordinates, unless this is a safe town/hub map.
8. Transition points to connected maps with coordinates.
9. Notes for making the map readable when the camera is zoomed around Juan.
10. Keep the design practical for a browser game and easy to implement in Tiled.

Do not generate code. Do not generate SVG. Give me a production-ready Tiled map planning document.
```

