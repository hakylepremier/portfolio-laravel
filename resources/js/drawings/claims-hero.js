import { prefersReducedMotion } from './motion';

const SWEEP_DELAY = 500;
const SWEEP_LENGTH = 1500;

// The line between the raw and the clean claims. It sweeps once when the page
// loads to show that it moves, and stops as soon as someone takes hold of it.
export default () => ({
    seam: 51,
    touched: false,

    init() {
        const rest = window.innerWidth <= 820 ? 42 : 51;
        this.seam = rest;

        if (prefersReducedMotion()) {
            return;
        }

        const start = performance.now();

        const sweep = (now) => {
            if (this.touched) {
                return;
            }

            const progress = Math.min(1, Math.max(0, now - start - SWEEP_DELAY) / SWEEP_LENGTH);
            this.seam = rest + 34 * Math.sin(Math.PI * 2 * progress) * (1 - progress);

            if (progress < 1) {
                requestAnimationFrame(sweep);
            }
        };

        requestAnimationFrame(sweep);
    },

    destroy() {
        this.touched = true;
    },

    move(event) {
        this.touched = true;
        this.seam = Number(event.target.value);
    },
});
