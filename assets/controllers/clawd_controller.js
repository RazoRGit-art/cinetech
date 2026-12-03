import { Controller } from '@hotwired/stimulus';

// Easter egg : le code Konami fait traverser l'écran à Clawd, la mascotte de Claude.
const KONAMI = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];

export default class extends Controller {
    static targets = ['sprite'];

    connect() {
        this.position = 0;
        this.onKey = this.onKey.bind(this);
        window.addEventListener('keydown', this.onKey);
    }

    disconnect() {
        window.removeEventListener('keydown', this.onKey);
    }

    onKey(event) {
        const key = event.key.length === 1 ? event.key.toLowerCase() : event.key;
        this.position = key === KONAMI[this.position] ? this.position + 1 : (key === KONAMI[0] ? 1 : 0);
        if (this.position === KONAMI.length) {
            this.position = 0;
            this.show();
        }
    }

    show() {
        const sprite = this.spriteTarget;
        sprite.hidden = false;
        sprite.classList.remove('is-walking');
        void sprite.offsetWidth; // relance l'animation si le code est retapé
        sprite.classList.add('is-walking');
        clearTimeout(this.timer);
        this.timer = setTimeout(() => { sprite.hidden = true; }, 8000);
    }
}
