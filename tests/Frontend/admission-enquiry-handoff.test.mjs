import assert from 'node:assert/strict';
import test from 'node:test';
import { claimAdmissionWhatsAppHandoff } from '../../resources/js/lib/admissionEnquiryHandoff.ts';

function storage() {
    const values = new Map();
    return {
        values,
        getItem: (key) => values.get(key) ?? null,
        setItem: (key, value) => values.set(key, value),
    };
}

test('opens a new saved reference once and prevents back/refresh loops', () => {
    const store = storage();
    assert.equal(
        claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC-1', true, store),
        true,
    );
    assert.equal(
        claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC-1', true, store),
        false,
    );
    assert.equal(
        claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC-2', true, store),
        true,
    );
});

test('does not open without the server-confirmed interactive submission flag', () => {
    const store = storage();
    assert.equal(
        claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC', false, store),
        false,
    );
    assert.equal(store.values.size, 0);
});

test('blocked storage falls back to explicit links without a redirect loop', () => {
    assert.equal(
        claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC', true, {
            getItem() {
                throw new Error('blocked');
            },
            setItem() {},
        }),
        false,
    );
    assert.equal(
        claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC', true, {
            getItem() {
                return null;
            },
            setItem() {
                throw new Error('blocked');
            },
        }),
        false,
    );
});

test('stores only a reference marker, never the parent enquiry details', () => {
    const store = storage();
    claimAdmissionWhatsAppHandoff('KSE-SYNTHETIC', true, store);
    assert.deepEqual(
        [...store.values],
        [['keystone:admission-whatsapp:KSE-SYNTHETIC', 'opened']],
    );
});
