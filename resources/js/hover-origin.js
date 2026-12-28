// Hover effects on links and buttons grow out from the cursor, and shrink back
// towards the point where it left. This notes those points as --origin-x and
// --origin-y. The CSS does the rest, and still works without this script.
const GROWS = '.link-large, .link-quiet, .button, .button-blue';

const clamp = (value, max) => Math.min(max, Math.max(0, value));

// Usually the link or button itself. A project's picture and the "Read next"
// band are links that light up a title.
const findGrowing = (link) => {
    if (link.matches(GROWS)) {
        return link;
    }

    return (link.closest('.card') ?? link).querySelector(GROWS);
};

// Moving the origin halfway through would make the effect jump.
const isMoving = (element) => {
    const grow = Number(getComputedStyle(element).getPropertyValue('--grow'));

    return grow > 0 && grow < 1;
};

const setOrigin = (event) => {
    const link = event.target.closest?.('a, button');

    // Moving between the parts inside one link is not entering or leaving it.
    if (event.pointerType !== 'mouse' || !link || link.contains(event.relatedTarget)) {
        return;
    }

    const element = findGrowing(link);

    if (!element || isMoving(element)) {
        return;
    }

    const box = element.getBoundingClientRect();
    element.style.setProperty('--origin-x', `${clamp(event.clientX - box.left, box.width)}px`);
    element.style.setProperty('--origin-y', `${clamp(event.clientY - box.top, box.height)}px`);
};

// The keyboard has no position, so go back to the starting point in the CSS.
const clearOrigin = (event) => {
    if (event.target.matches('a:focus-visible, button:focus-visible')) {
        const element = findGrowing(event.target);
        element?.style.removeProperty('--origin-x');
        element?.style.removeProperty('--origin-y');
    }
};

// Listening on the document also covers what Livewire adds to the page later.
export const followCursor = () => {
    document.addEventListener('pointerover', setOrigin);
    document.addEventListener('pointerout', setOrigin);
    document.addEventListener('focusin', clearOrigin);
};
