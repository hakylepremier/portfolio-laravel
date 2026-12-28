// Only load the highlighter on pages that show code.
const blocks = document.querySelectorAll('pre code');

if (blocks.length) {
    const { default: hljs } = await import('highlight.js/lib/common');

    blocks.forEach((block) => hljs.highlightElement(block));
}
