/**
 * Multi-step form: <form data-stepper data-step="1"> with <fieldset data-step-panel="n">.
 * Without JavaScript every step stays visible and the form still posts in one go.
 * "Next" checks the current step's fields with the browser's own validation first.
 */
export function initSteppers(doc = document) {
    doc.querySelectorAll('form[data-stepper]').forEach((form) => {
        const panels = [...form.querySelectorAll('[data-step-panel]')];
        const last = panels.length;
        let current = Math.min(
            Math.max(Number(form.dataset.step) || 1, 1),
            last,
        );

        form.noValidate = false;
        form.querySelectorAll(
            '[data-step-next], [data-step-back], [data-step-nav]',
        ).forEach((el) => {
            el.hidden = false;
        });

        const show = (step, focus) => {
            current = step;
            form.dataset.step = String(step);
            panels.forEach((panel) => {
                panel.hidden = Number(panel.dataset.stepPanel) !== step;
            });
            form.querySelectorAll('[data-stepper-dot]').forEach((dot) => {
                const n = Number(dot.dataset.stepperDot);
                dot.querySelector('span')?.classList.toggle(
                    'bg-primary',
                    n <= step,
                );
                dot.querySelector('span')?.classList.toggle(
                    'bg-muted',
                    n > step,
                );
                if (n === step) {
                    dot.setAttribute('aria-current', 'step');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });

            if (focus) {
                const panel = panels[step - 1];
                const target =
                    panel.querySelector('[aria-invalid="true"]') ??
                    panel.querySelector('input, select, textarea');
                target?.focus();
            }
        };

        const stepIsValid = (step) => {
            const fields = [
                ...panels[step - 1].querySelectorAll('input, select, textarea'),
            ];
            const invalid = fields.find((field) => !field.checkValidity());

            if (invalid) {
                invalid.reportValidity();

                return false;
            }

            return true;
        };

        form.addEventListener('click', (event) => {
            const target =
                event.target instanceof Element ? event.target : null;

            if (target?.closest('[data-step-next]') && stepIsValid(current)) {
                show(Math.min(current + 1, last), true);
            } else if (target?.closest('[data-step-back]')) {
                show(Math.max(current - 1, 1), true);
            }
        });

        // Enter in an early step moves forward instead of submitting a half-filled form.
        form.addEventListener(
            'submit',
            (event) => {
                if (current < last) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    if (stepIsValid(current)) {
                        show(current + 1, true);
                    }
                }
            },
            true,
        );

        show(current, form.querySelector('[aria-invalid="true"]') !== null);
    });
}
