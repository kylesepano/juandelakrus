import './bootstrap';
import '../css/app.css';
import React, { useEffect, useMemo, useState } from 'react';
import { createRoot } from 'react-dom/client';

const A = '/assets';
const TILE = 48;
const WORLD_COLS = 54;
const WORLD_ROWS = 38;
const VIEW_W = 960;
const VIEW_H = 640;

const directions = {
  up: { dx: 0, dy: -1, label: 'North' },
  down: { dx: 0, dy: 1, label: 'South' },
  left: { dx: -1, dy: 0, label: 'West' },
  right: { dx: 1, dy: 0, label: 'East' },
};

function App() {
  const [hero, setHero] = useState({ x: 27, y: 20, facing: 'down', walking: false });

  const camera = useMemo(() => {
    const heroPx = hero.x * TILE + TILE / 2;
    const heroPy = hero.y * TILE + TILE / 2;
    return {
      x: clamp(heroPx - VIEW_W / 2, 0, WORLD_COLS * TILE - VIEW_W),
      y: clamp(heroPy - VIEW_H / 2, 0, WORLD_ROWS * TILE - VIEW_H),
    };
  }, [hero.x, hero.y]);

  const faceOrMove = (dir) => {
    setHero((current) => {
      if (current.facing !== dir) {
        return { ...current, facing: dir, walking: false };
      }

      const next = {
        x: clamp(current.x + directions[dir].dx, 1, WORLD_COLS - 2),
        y: clamp(current.y + directions[dir].dy, 1, WORLD_ROWS - 2),
      };

      return { ...current, ...next, walking: true };
    });

    window.setTimeout(() => {
      setHero((current) => ({ ...current, walking: false }));
    }, 180);
  };

  useEffect(() => {
    const onKeyDown = (event) => {
      const key = event.key.toLowerCase();
      const dir = {
        w: 'up',
        arrowup: 'up',
        s: 'down',
        arrowdown: 'down',
        a: 'left',
        arrowleft: 'left',
        d: 'right',
        arrowright: 'right',
      }[key];

      if (!dir) return;
      event.preventDefault();
      faceOrMove(dir);
    };

    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, []);

  return (
    <main className="game-shell">
      <section className="game-frame">
        <header className="game-hud">
          <img src={`${A}/logo/juan-de-la-krus-logo.svg`} alt="Juan DeLa Krus" />
          <div>
            <strong>Juan DeLa Krus</strong>
            <span>Face with one press. Walk with the same direction again.</span>
          </div>
        </header>

        <div className="viewport" style={{ width: VIEW_W, height: VIEW_H }}>
          <div
            className="world-map"
            style={{
              width: WORLD_COLS * TILE,
              height: WORLD_ROWS * TILE,
              transform: `translate(${-camera.x}px, ${-camera.y}px)`,
            }}
          >
            <MapDecoration />
            <Juan hero={hero} />
          </div>
        </div>

        <footer className="controls">
          <button onClick={() => faceOrMove('up')}>Up</button>
          <button onClick={() => faceOrMove('left')}>Left</button>
          <button onClick={() => faceOrMove('down')}>Down</button>
          <button onClick={() => faceOrMove('right')}>Right</button>
          <p>WASD or arrow keys. Facing: {directions[hero.facing].label}. Tile: {hero.x}, {hero.y}.</p>
        </footer>
      </section>
    </main>
  );
}

function Juan({ hero }) {
  const sprite = `${A}/characters/juan-${hero.walking ? 'walk' : 'idle'}-${hero.facing}.svg`;

  return (
    <div
      className="juan-sprite"
      style={{
        left: hero.x * TILE + TILE / 2,
        top: hero.y * TILE + TILE,
      }}
    >
      <img src={sprite} alt={`Juan facing ${hero.facing}`} />
    </div>
  );
}

function MapDecoration() {
  const trees = [
    [6, 5], [8, 7], [11, 6], [15, 9], [34, 7], [37, 9], [41, 5], [45, 10],
    [5, 28], [10, 30], [15, 27], [36, 29], [41, 31], [47, 27],
  ];
  const rocks = [[21, 11], [23, 12], [18, 25], [32, 21], [44, 20], [48, 18]];
  const houses = [[24, 17], [29, 16], [24, 22], [31, 22]];

  return (
    <>
      <div className="path path-main" />
      <div className="path path-cross" />
      <div className="river" />
      {trees.map(([x, y], index) => <MapObject key={`tree-${index}`} type="tree" x={x} y={y} />)}
      {rocks.map(([x, y], index) => <MapObject key={`rock-${index}`} type="rock" x={x} y={y} />)}
      {houses.map(([x, y], index) => <MapObject key={`house-${index}`} type="house" x={x} y={y} />)}
      <MapObject type="chapel" x={28} y={11} />
      <MapObject type="sign" x={22} y={20} />
    </>
  );
}

function MapObject({ type, x, y }) {
  return <div className={`map-object ${type}`} style={{ left: x * TILE, top: y * TILE }} />;
}

function clamp(value, min, max) {
  return Math.max(min, Math.min(max, value));
}

createRoot(document.getElementById('root')).render(<App />);
