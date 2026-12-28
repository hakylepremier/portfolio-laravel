import { prefersReducedMotion } from './motion';

const HIGHLIGHT = 'color-mix(in srgb, var(--color-blue) 45%, var(--color-raised))';
const HIGHLIGHT_LENGTH = 1200;

// Switch between releases of the catalogue. The answers that changed light up
// for a moment, so the eye finds them without comparing every row.
export default (releases) => ({
    release: 0,
    releases,

    init() {
        this.$watch('release', (now, before) => this.highlightChanges(now, before));
    },

    highlightChanges(now, before) {
        if (prefersReducedMotion()) {
            return;
        }

        [...this.$refs.names.children].forEach((row, i) => {
            const answer = row.lastElementChild;

            // Someone clicking quickly should only see the latest changes.
            answer.getAnimations().forEach((animation) => animation.cancel());

            // An item is [id, name], or null when nobody is sure yet.
            if (String(this.releases[now].items[i]) === String(this.releases[before].items[i])) {
                return;
            }

            // The shadow widens the highlight without moving the text.
            answer.animate(
                [{ backgroundColor: HIGHLIGHT, boxShadow: `0 0 0 8px ${HIGHLIGHT}` }, {}],
                { duration: HIGHLIGHT_LENGTH, easing: 'ease-out' },
            );
        });
    },
});
