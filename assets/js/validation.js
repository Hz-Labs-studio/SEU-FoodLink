/**
 * SEU FoodLink - Client-side Form Validation
 */

document.addEventListener('DOMContentLoaded', function() {
    // Phone number inputs: allow only digits and format
    const phoneInputs = document.querySelectorAll('input[type="tel"], input[name*="phone"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            // Remove non-digit characters except leading plus
            let val = this.value.replace(/[^\d]/g, '');
            if (val.length > 10) {
                val = val.substring(0, 10);
            }
            this.value = val;
        });
    });

    // Form validation before submit
    const validatedForms = document.querySelectorAll('form[data-validate]');
    validatedForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    highlightError(field, 'This field is required');
                } else {
                    clearError(field);
                }
            });

            // Password confirmation check if present
            const pass = form.querySelector('input[name="password"]');
            const passConfirm = form.querySelector('input[name="confirm_password"]');
            if (pass && passConfirm && pass.value !== passConfirm.value) {
                isValid = false;
                highlightError(passConfirm, 'Passwords do not match');
            }

            // Phone format check
            const phoneField = form.querySelector('input[name*="phone"]');
            if (phoneField && phoneField.value) {
                const phoneVal = phoneField.value.trim();
                if (!/^0[0-9]{9}$/.test(phoneVal)) {
                    isValid = false;
                    highlightError(phoneField, 'Enter a valid 10-digit mobile number starting with 0');
                }
            }

            if (!isValid) {
                e.preventDefault();
                showToast('Please correct the errors in the form.', 'error');
            }
        });
    });

    function highlightError(field, message) {
        field.style.borderColor = 'var(--color-danger)';
        let errEl = field.parentElement.querySelector('.form-error-msg');
        if (!errEl) {
            errEl = document.createElement('span');
            errEl.className = 'form-error form-error-msg';
            field.parentElement.appendChild(errEl);
        }
        errEl.textContent = message;
    }

    function clearError(field) {
        field.style.borderColor = '';
        const errEl = field.parentElement.querySelector('.form-error-msg');
        if (errEl) {
            errEl.remove();
        }
    }
});
