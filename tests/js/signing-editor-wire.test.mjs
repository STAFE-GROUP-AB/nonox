import assert from 'node:assert/strict';
import test from 'node:test';

// Just enough of a page for signing-editor.js to load and listen in.
const listeners = {};
const listen = (type, handler) => (listeners[type] ??= []).push(handler);

class Element {
    constructor(matches, { attributes = {}, dataset = {}, style = {}, parent = null } = {}) {
        Object.assign(this, { matches, attributes, dataset, style, parent });
    }

    closest(selector) {
        return this.matches.includes(selector) ? this : (this.parent?.closest(selector) ?? null);
    }

    getAttribute(name) {
        return this.attributes[name] ?? null;
    }

    getBoundingClientRect() {
        return { left: 0, top: 0, width: 595.28, height: 841.89 };
    }

    setPointerCapture() {}
}

// As Livewire's own $wire: a name it does not know becomes a call to the server.
const calls = [];
const wire = new Proxy({}, {
    get: (target, name) => (...parameters) => {
        calls.push([name, ...parameters]);

        return Promise.resolve();
    },
});

globalThis.Element = Element;
globalThis.MutationObserver = class { observe() {} };
globalThis.window = { Livewire: { find: (id) => (id === 'wizard' ? wire : undefined) }, addEventListener: listen, removeEventListener() {} };
globalThis.document = { body: {}, addEventListener: listen, querySelector: () => null, querySelectorAll: () => [] };

await import('../../resources/js/signing-editor.js');

const root = new Element(['[wire\\:id]'], { attributes: { 'wire:id': 'wizard' } });
const page = new Element(['[data-editor-page]', '[data-editor-page]:not([data-rotated])'], {
    dataset: { editorPage: '2', pageWidth: '59528', pageHeight: '84189' },
    parent: root,
});
const box = new Element(['[data-field-box]'], { dataset: { fieldBox: '3' }, parent: page });

/** What the wizard is asked to do when the event is fired. */
function sent(type, event) {
    calls.length = 0;
    assert.doesNotThrow(() => listeners[type].forEach((handler) => handler({ preventDefault() {}, ...event })));

    return [...calls];
}

test('a field type dropped on a page is added there by the wizard', () => {
    const dataTransfer = { getData: () => 'signature' };

    assert.deepEqual(sent('drop', { target: page, dataTransfer, clientX: 0, clientY: 841.89 }), [['addFieldAt', 'signature', 2, 0, 0]]);
});

test('the arrow keys and delete on a focused box reach the wizard', () => {
    const [[name, index, dx]] = sent('keydown', { target: box, key: 'ArrowRight' });

    assert.equal(name, 'nudge');
    assert.equal(index, 3);
    assert.ok(dx > 0);
    assert.deepEqual(sent('keydown', { target: box, key: 'Delete' }), [['removeField', 3]]);
});

test('a box on a page without a Livewire component is left alone', () => {
    const loose = new Element(['[data-field-box]'], { dataset: { fieldBox: '1' } });

    assert.deepEqual(sent('keydown', { target: loose, key: 'ArrowRight' }), []);
});
