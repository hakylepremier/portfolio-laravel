import catalogueReleases from './drawings/catalogue-releases';
import claimDate from './drawings/claim-date';
import claimsHero from './drawings/claims-hero';
import claimsPlatform from './drawings/claims-platform';
import claimsTable from './drawings/claims-table';
import { followCursor } from './hover-origin';

// Alpine comes with Livewire, and starts after this file has run.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('catalogueReleases', catalogueReleases);
    window.Alpine.data('claimDate', claimDate);
    window.Alpine.data('claimsHero', claimsHero);
    window.Alpine.data('claimsPlatform', claimsPlatform);
    window.Alpine.data('claimsTable', claimsTable);
});

followCursor();

// Only load the highlighter on pages that show code.
const blocks = document.querySelectorAll('pre code');

if (blocks.length) {
    import('highlight.js/lib/common').then(({ default: hljs }) => {
        blocks.forEach((block) => hljs.highlightElement(block));
    });
}
