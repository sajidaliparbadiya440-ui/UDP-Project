/**
 * Form Validation
 * Ticket Booking System
 */

document.addEventListener('DOMContentLoaded', function() {

    // ---- Registration Form Validation ----
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            let isValid = true;
            clearErrors();

            // Name
            const name = document.getElementById('name');
            if (!name.value.trim()) {
                showError(name, 'Name is required');
                isValid = false;
            } else if (name.value.trim().length < 2) {
                showError(name, 'Name must be at least 2 characters');
                isValid = false;
            }

            // Email
            const email = document.getElementById('email');
            if (!email.value.trim()) {
                showError(email, 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email');
                isValid = false;
            }

            // Phone
            const phone = document.getElementById('phone');
            if (phone && phone.value.trim() && !isValidPhone(phone.value)) {
                showError(phone, 'Please enter a valid phone number');
                isValid = false;
            }

            // Password
            const password = document.getElementById('password');
            if (!password.value) {
                showError(password, 'Password is required');
                isValid = false;
            } else if (password.value.length < 6) {
                showError(password, 'Password must be at least 6 characters');
                isValid = false;
            }

            // Confirm Password
            const confirmPassword = document.getElementById('confirmPassword');
            if (confirmPassword) {
                if (!confirmPassword.value) {
                    showError(confirmPassword, 'Please confirm your password');
                    isValid = false;
                } else if (password.value !== confirmPassword.value) {
                    showError(confirmPassword, 'Passwords do not match');
                    isValid = false;
                }
            }

            if (!isValid) e.preventDefault();
        });
    }
  
    // ---- Login Form Validation ----
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            clearErrors();

            const email = document.getElementById('email');
            if (!email.value.trim()) {
                showError(email, 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email');
                isValid = false;
            }

            const password = document.getElementById('password');
            if (!password.value) {
                showError(password, 'Password is required');
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    }

    // ---- Contact Form Validation ----
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            let isValid = true;
            clearErrors();

            const name = document.getElementById('contactName');
            if (name && !name.value.trim()) {
                showError(name, 'Name is required');
                isValid = false;
            }

            const email = document.getElementById('contactEmail');
            if (email && !email.value.trim()) {
                showError(email, 'Email is required');
                isValid = false;
            } else if (email && !isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email');
                isValid = false;
            }

            const subject = document.getElementById('contactSubject');
            if (subject && !subject.value.trim()) {
                showError(subject, 'Subject is required');
                isValid = false;
            }

            const message = document.getElementById('contactMessage');
            if (message && !message.value.trim()) {
                showError(message, 'Message is required');
                isValid = false;
            } else if (message && message.value.trim().length < 10) {
                showError(message, 'Message must be at least 10 characters');
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    }

    // ---- Password Strength Meter ----
    const passwordInput = document.getElementById('password');
    const strengthBars = document.querySelectorAll('.strength-bar');
    const strengthText = document.querySelector('.strength-text');

    if (passwordInput && strengthBars.length > 0) {
        passwordInput.addEventListener('input', function() {
            const strength = getPasswordStrength(this.value);
            updateStrengthUI(strength);
        });
    }

    function getPasswordStrength(password) {
        let score = 0;
        if (password.length >= 6) score++;
        if (password.length >= 10) score++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[^a-zA-Z0-9]/.test(password)) score++;
        return Math.min(score, 4);
    }

    function updateStrengthUI(strength) {
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        const classes = ['', '', 'medium', 'strong', 'strong'];

        strengthBars.forEach((bar, index) => {
            bar.classList.remove('active', 'medium', 'strong');
            if (index < strength) {
                bar.classList.add('active');
                if (classes[strength]) bar.classList.add(classes[strength]);
            }
        });

        if (strengthText) {
            strengthText.textContent = labels[strength] || '';
        }
    }

    // ---- Toggle Password Visibility ----
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // ---- Real-time validation feedback ----
    document.querySelectorAll('.form-control[required]').forEach(input => {
        input.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');
            const errorEl = this.parentElement.querySelector('.form-error');
            if (errorEl) errorEl.remove();
        });
    });

    // ---- Helper Functions ----
    function showError(element, message) {
        element.classList.add('is-invalid');
        const parent = element.closest('.form-group') || element.parentElement;
        let errorEl = parent.querySelector('.form-error');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'form-error';
            parent.appendChild(errorEl);
        }
        errorEl.textContent = message;
    }

    function clearErrors() {
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.form-error').forEach(el => el.remove());
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidPhone(phone) {
        return /^[0-9]{10,15}$/.test(phone.replace(/[\s-+]/g, ''));
    }

});
