/**
 * Client-side form validation.
 * Same rules as includes/Validator.php. Errors appear under each field
 * while typing and on submit; the form is not sent while any field is
 * invalid. The server repeats every check, so this is for usability.
 */
(function () {
    'use strict';

    var USERNAME_RE = /^[A-Za-z0-9._]{3,30}$/;
    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    /**
     * Rules per form. Each rule gets the form and returns an error
     * message, or '' when the field is valid.
     * @type {Object<string, Object<string, function(HTMLFormElement): string>>}
     */
    var RULES = {
        register: {
            username: function (f) {
                return USERNAME_RE.test(f.username.value.trim()) ? ''
                    : 'Το username πρέπει να έχει 3–30 λατινικούς χαρακτήρες, ψηφία, «.» ή «_».';
            },
            email: checkEmail,
            password: function (f) {
                var p = f.password.value;
                return p.length >= 8 && /[A-Za-z]/.test(p) && /\d/.test(p) ? ''
                    : 'Ο κωδικός θέλει τουλάχιστον 8 χαρακτήρες με γράμμα και αριθμό.';
            },
            password_confirm: function (f) {
                return f.password_confirm.value !== '' && f.password_confirm.value === f.password.value
                    ? '' : 'Οι κωδικοί δεν ταιριάζουν.';
            },
            role_id: function (f) {
                return f.querySelector('input[name="role_id"]:checked') ? '' : 'Επιλέξτε ρόλο.';
            },
            reg_code: function (f) {
                // The real code is checked only on the server.
                return /^[A-Za-z0-9]{4,20}$/.test(f.reg_code.value.trim()) ? ''
                    : 'Συμπληρώστε τον κωδικό εγγραφής.';
            }
        },
        login: {
            email: checkEmail,
            password: function (f) {
                return f.password.value !== '' ? '' : 'Συμπληρώστε τον κωδικό.';
            }
        }
    };

    /**
     * @param {HTMLFormElement} f
     * @returns {string}
     */
    function checkEmail(f) {
        return EMAIL_RE.test(f.email.value.trim()) ? '' : 'Δώστε ένα έγκυρο email.';
    }

    /**
     * Shows (or clears) the error of one field.
     * @param {HTMLFormElement} form
     * @param {string} name Field name.
     * @param {string} message '' to clear.
     */
    function showError(form, name, message) {
        var slot = form.querySelector('[data-error-for="' + name + '"]');
        if (slot) {
            slot.textContent = message;
        }
        form.querySelectorAll('[name="' + name + '"]').forEach(function (input) {
            input.classList.toggle('is-invalid', message !== '');
            input.setAttribute('aria-invalid', message !== '' ? 'true' : 'false');
        });
    }

    /**
     * Runs one rule and displays its result.
     * @returns {boolean} True when valid.
     */
    function validateField(form, rules, name) {
        var message = rules[name](form);
        showError(form, name, message);
        return message === '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-validate]').forEach(function (form) {
            var rules = RULES[form.dataset.validate];
            if (!rules) {
                return;
            }
            var touched = {};

            // Live feedback once a field has been left at least once.
            form.addEventListener('focusout', function (e) {
                if (rules[e.target.name]) {
                    touched[e.target.name] = true;
                    validateField(form, rules, e.target.name);
                }
            });
            form.addEventListener('input', function (e) {
                var name = e.target.name;
                if (rules[name] && touched[name]) {
                    validateField(form, rules, name);
                }
                // Re-check the confirmation when the password changes.
                if (name === 'password' && rules.password_confirm && touched.password_confirm) {
                    validateField(form, rules, 'password_confirm');
                }
            });
            form.addEventListener('change', function (e) {
                if (e.target.name === 'role_id') {
                    validateField(form, rules, 'role_id');
                }
            });

            form.addEventListener('submit', function (e) {
                var firstInvalid = null;
                Object.keys(rules).forEach(function (name) {
                    if (!validateField(form, rules, name) && !firstInvalid) {
                        firstInvalid = form.querySelector('[name="' + name + '"]');
                    }
                });
                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                }
            });
        });
    });
})();
