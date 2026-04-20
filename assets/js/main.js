document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    initValidation();
    initCounters();
});

function initTabs() {
    document.querySelectorAll('[data-tab-group]').forEach((group) => {
        const buttons = Array.from(group.querySelectorAll('[data-tab-target]'));
        const panels = Array.from(group.querySelectorAll('[data-tab-panel]'));

        if (!buttons.length || !panels.length) {
            return;
        }

        const activateTab = (target) => {
            buttons.forEach((button) => {
                button.classList.toggle('is-active', button.dataset.tabTarget === target);
            });

            panels.forEach((panel) => {
                panel.classList.toggle('is-active', panel.dataset.tabPanel === target);
            });
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => activateTab(button.dataset.tabTarget));
        });

        const defaultButton = buttons.find((button) => button.classList.contains('is-active')) || buttons[0];
        activateTab(defaultButton.dataset.tabTarget);
    });
}

function initValidation() {
    document.querySelectorAll('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const messageBox = form.querySelector('[data-form-message]');
            const fields = Array.from(form.querySelectorAll('input, textarea, select')).filter((field) => {
                return field.hasAttribute('required') || field.dataset.validate === 'required';
            });
            const errors = [];

            fields.forEach((field) => {
                const value = getFieldValue(field);
                const label = getFieldLabel(field);

                if (!value) {
                    errors.push(`${label} is required.`);
                    markField(field, false);
                    return;
                }

                if (field.type === 'email' && !isValidEmail(value)) {
                    errors.push(`${label} must be a valid email address.`);
                    markField(field, false);
                    return;
                }

                if (field.type === 'file' && field.files && field.files[0] && field.dataset.maxSizeMb) {
                    const maxSize = Number(field.dataset.maxSizeMb) * 1024 * 1024;
                    if (field.files[0].size > maxSize) {
                        errors.push(`${label} must be smaller than ${field.dataset.maxSizeMb} MB.`);
                        markField(field, false);
                        return;
                    }
                }

                markField(field, true);
            });

            if (errors.length > 0) {
                event.preventDefault();
                if (messageBox) {
                    messageBox.textContent = errors[0];
                    messageBox.classList.add('is-error');
                }
            } else if (messageBox) {
                messageBox.textContent = '';
                messageBox.classList.remove('is-error');
            }
        });
    });
}

function initCounters() {
    document.querySelectorAll('[data-counter]').forEach((field) => {
        const output = document.querySelector(`[data-counter-output="${field.dataset.counter}"]`);
        if (!output) {
            return;
        }

        const update = () => {
            output.textContent = `${field.value.length}/${field.getAttribute('maxlength') || '∞'}`;
        };

        field.addEventListener('input', update);
        update();
    });
}

function getFieldValue(field) {
    if (field.type === 'checkbox' || field.type === 'radio') {
        return field.checked ? field.value : '';
    }

    return String(field.value || '').trim();
}

function getFieldLabel(field) {
    return field.getAttribute('aria-label') || field.getAttribute('placeholder') || field.name.replace(/_/g, ' ');
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function markField(field, isValid) {
    field.classList.toggle('is-invalid', !isValid);
}
