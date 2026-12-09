/**
 * Inline validation for <form data-validate novalidate>. Messages go into the field's
 * <p data-error-for="name"> slot (x-input-error) instead of browser bubbles, and the field
 * gets aria-invalid + aria-describedby. Custom text: data-error-required, data-error-type,
 * data-error-match (with data-match="other_field"). The server still validates everything.
 */
const FIELDS = 'input:not([type=hidden]), select, textarea';

function messageFor(field) {
    const v = field.validity;

    if (v.customError || v.valid) {
        return field.validationMessage;
    }

    if (v.valueMissing) {
        return field.dataset.errorRequired ?? field.validationMessage;
    }

    if (v.typeMismatch || v.patternMismatch) {
        return field.dataset.errorType ?? field.validationMessage;
    }

    return field.validationMessage;
}

function describedBy(field, invalid) {
    const errorId = `${field.name}-error`;
    const ids = new Set(
        (field.getAttribute('aria-describedby') ?? '')
            .split(/\s+/)
            .filter(Boolean),
    );

    if (field.dataset.hint) {
        ids.add(field.dataset.hint);
    }

    if (invalid) {
        ids.add(errorId);
    } else {
        ids.delete(errorId);
    }

    if (ids.size > 0) {
        field.setAttribute('aria-describedby', [...ids].join(' '));
    } else {
        field.removeAttribute('aria-describedby');
    }
}

/** Validate one field, show or clear its inline message. Returns true when valid. */
export function validateField(field) {
    if (!field.name || field.disabled) {
        return true;
    }

    const form = field.form;

    if (field.dataset.match && form) {
        const other = form.elements.namedItem(field.dataset.match);
        const mismatch =
            other &&
            'value' in other &&
            field.value !== '' &&
            field.value !== other.value;
        field.setCustomValidity(
            mismatch
                ? (field.dataset.errorMatch ?? 'The values do not match.')
                : '',
        );
    }

    const valid = field.checkValidity();
    const slot = form?.querySelector(`[data-error-for="${field.name}"]`);

    if (valid) {
        field.removeAttribute('aria-invalid');
        if (slot) {
            slot.textContent = '';
        }
    } else {
        field.setAttribute('aria-invalid', 'true');
        if (slot) {
            slot.textContent = messageFor(field);
        }
    }

    describedBy(field, !valid);

    return valid;
}

/** Validate several fields; focus the first invalid one. Returns true when all are valid. */
export function validateFields(fields) {
    let firstInvalid = null;

    fields.forEach((field) => {
        if (!validateField(field) && !firstInvalid) {
            firstInvalid = field;
        }
    });

    firstInvalid?.focus();

    return firstInvalid === null;
}

export function initValidation(doc = document) {
    doc.querySelectorAll('form[data-validate]').forEach((form) => {
        const fields = () => [...form.querySelectorAll(FIELDS)];

        // Check when leaving a field, then live once it has been flagged.
        form.addEventListener('focusout', (event) => {
            const field = event.target;
            if (
                field instanceof HTMLElement &&
                field.matches(FIELDS) &&
                field.value !== ''
            ) {
                validateField(field);
            }
        });
        form.addEventListener('input', (event) => {
            const field = event.target;
            if (
                field instanceof HTMLElement &&
                field.getAttribute('aria-invalid') === 'true'
            ) {
                validateField(field);
            }
            // Re-check a confirmation field when the field it must match changes.
            fields()
                .filter((f) => f.dataset.match === field.name && f.value !== '')
                .forEach((f) => validateField(f));
        });

        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) {
                return;
            }

            const invalid = fields().find((field) => !validateField(field));

            if (invalid) {
                event.preventDefault();
                event.stopImmediatePropagation();
                // A field on another step: ask the stepper to show it.
                const panel = invalid.closest('[data-step-panel]');
                if (panel?.hidden) {
                    form.dispatchEvent(
                        new CustomEvent('stepper:show', {
                            detail: Number(panel.dataset.stepPanel),
                        }),
                    );
                }
                invalid.focus();
            }
        });
    });
}
