export function showElement(element) {
    if (!element) {
        return;
    }

    element.classList.remove('hidden');
}

export function hideElement(element) {
    if (!element) {
        return;
    }

    element.classList.add('hidden');
}

export function setText(element, text) {
    if (!element) {
        return;
    }

    element.textContent = text;
}
