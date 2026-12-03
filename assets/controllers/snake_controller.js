import { Controller } from '@hotwired/stimulus';

// Easter egg : taper « snake » (hors champ de saisie) ouvre un Snake aux couleurs de la bande raster.
const SECRET = 'snake';
const GRID = 20;
const DIRS = {
    ArrowUp: [0, -1], z: [0, -1], w: [0, -1],
    ArrowDown: [0, 1], s: [0, 1],
    ArrowLeft: [-1, 0], q: [-1, 0], a: [-1, 0],
    ArrowRight: [1, 0], d: [1, 0],
};

export default class extends Controller {
    static targets = ['dialog', 'canvas', 'score', 'best', 'status'];

    connect() {
        this.typed = '';
        this.onWindowKey = this.onWindowKey.bind(this);
        this.onGameKey = this.onGameKey.bind(this);
        this.stop = this.stop.bind(this);
        window.addEventListener('keydown', this.onWindowKey);
        this.dialogTarget.addEventListener('keydown', this.onGameKey);
        this.dialogTarget.addEventListener('close', this.stop);
        this.canvasTarget.addEventListener('pointerdown', (e) => { this.touch = [e.clientX, e.clientY]; });
        this.canvasTarget.addEventListener('pointerup', (e) => this.onSwipe(e));
        const css = getComputedStyle(document.documentElement);
        this.colors = Object.fromEntries(['ground', 'ground-up', 'line', 'amber', 'orange', 'magenta', 'violet', 'cyan']
            .map((name) => [name, css.getPropertyValue(`--${name}`).trim()]));
    }

    disconnect() {
        window.removeEventListener('keydown', this.onWindowKey);
        this.stop();
    }

    onWindowKey(event) {
        if (this.dialogTarget.open || event.target.closest?.('input, textarea, select, [contenteditable]')) return;
        this.typed = (this.typed + event.key.toLowerCase()).slice(-SECRET.length);
        if (this.typed === SECRET) {
            this.typed = '';
            this.open();
        }
    }

    open() {
        this.bestTarget.textContent = this.readBest();
        this.reset();
        this.draw();
        this.dialogTarget.showModal();
    }

    onGameKey(event) {
        const key = event.key.length === 1 ? event.key.toLowerCase() : event.key;
        if (key === ' ') {
            event.preventDefault();
            if (!this.timer) this.start();
        } else if (DIRS[key]) {
            event.preventDefault();
            this.turn(DIRS[key]);
        }
    }

    onSwipe(event) {
        if (!this.touch) return;
        const dx = event.clientX - this.touch[0];
        const dy = event.clientY - this.touch[1];
        this.touch = null;
        if (!this.timer) return this.start();
        if (Math.max(Math.abs(dx), Math.abs(dy)) < 20) return;
        this.turn(Math.abs(dx) > Math.abs(dy) ? [Math.sign(dx), 0] : [0, Math.sign(dy)]);
    }

    turn(next) {
        // Pas de demi-tour sur soi-même.
        if (next[0] + this.dir[0] === 0 && next[1] + this.dir[1] === 0) return;
        this.nextDir = next;
    }

    reset() {
        this.snake = [{ x: 8, y: 10 }, { x: 7, y: 10 }, { x: 6, y: 10 }];
        this.dir = this.nextDir = [1, 0];
        this.score = 0;
        this.scoreTarget.textContent = '0';
        this.placeFood();
    }

    start() {
        if (this.over) this.reset();
        this.over = false;
        this.statusTarget.textContent = 'Mange les bobines de film !';
        this.schedule();
    }

    schedule() {
        clearInterval(this.timer);
        this.timer = setInterval(() => this.step(), Math.max(60, 140 - this.score * 4));
    }

    stop() {
        clearInterval(this.timer);
        this.timer = null;
    }

    step() {
        this.dir = this.nextDir;
        const head = { x: this.snake[0].x + this.dir[0], y: this.snake[0].y + this.dir[1] };
        const eats = head.x === this.food.x && head.y === this.food.y;
        const body = eats ? this.snake : this.snake.slice(0, -1); // la queue libère sa case si on ne grandit pas
        const outside = head.x < 0 || head.y < 0 || head.x >= GRID || head.y >= GRID;

        if (outside || body.some((c) => c.x === head.x && c.y === head.y)) return this.gameOver();

        this.snake.unshift(head);
        if (eats) {
            this.score += 1;
            this.scoreTarget.textContent = this.score;
            if (this.snake.length === GRID * GRID) return this.gameOver('Grille remplie. Respect.');
            this.placeFood();
            this.schedule();
        } else {
            this.snake.pop();
        }
        this.draw();
    }

    gameOver(message = 'GAME OVER') {
        this.stop();
        this.over = true;
        if (this.score > this.readBest()) {
            this.bestTarget.textContent = this.score;
            try { localStorage.setItem('cinetech-snake-best', String(this.score)); } catch {}
        }
        this.statusTarget.textContent = `${message} · Espace pour rejouer`;
        this.draw();
    }

    placeFood() {
        do {
            this.food = { x: Math.floor(Math.random() * GRID), y: Math.floor(Math.random() * GRID) };
        } while (this.snake.some((c) => c.x === this.food.x && c.y === this.food.y));
    }

    readBest() {
        try { return Number(localStorage.getItem('cinetech-snake-best')) || 0; } catch { return 0; }
    }

    draw() {
        const ctx = this.canvasTarget.getContext('2d');
        const cell = this.canvasTarget.width / GRID;
        const c = this.colors;
        ctx.fillStyle = c.ground;
        ctx.fillRect(0, 0, this.canvasTarget.width, this.canvasTarget.height);

        ctx.fillStyle = c.line; // points de grille façon écran CRT
        for (let x = 0; x < GRID; x++) for (let y = 0; y < GRID; y++) ctx.fillRect(x * cell + cell / 2 - 1, y * cell + cell / 2 - 1, 2, 2);

        // Bobine de film : les 4 bandes de la signature raster.
        [c.amber, c.orange, c.magenta, c.violet].forEach((color, i) => {
            ctx.fillStyle = color;
            ctx.fillRect(this.food.x * cell + 2, this.food.y * cell + 2 + i * (cell - 4) / 4, cell - 4, (cell - 4) / 4);
        });

        this.snake.forEach((part, i) => {
            ctx.fillStyle = i === 0 ? c.cyan : (i % 2 ? c.amber : c.orange);
            ctx.fillRect(part.x * cell + 1, part.y * cell + 1, cell - 2, cell - 2);
        });

        if (this.over) {
            ctx.fillStyle = 'rgba(13, 8, 32, .6)';
            ctx.fillRect(0, 0, this.canvasTarget.width, this.canvasTarget.height);
        }
    }
}
