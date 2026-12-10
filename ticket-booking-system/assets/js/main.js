/**
 * Main JavaScript
 * Ticket Booking System
 */

document.addEventListener('DOMContentLoaded', function() {

    // ---- Navbar Scroll Effect ----
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // ---- Mobile Navigation Toggle ----
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navLinks.classList.toggle('show');
        });

        // Close mobile menu on link click
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navToggle.classList.remove('active');
                navLinks.classList.remove('show');
            });
        });
    }

    // ---- User Dropdown ----
    const dropdownBtn = document.getElementById('userDropdownBtn');
    const dropdownMenu = document.getElementById('userDropdownMenu');
    if (dropdownBtn && dropdownMenu) {
        dropdownBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });

        document.addEventListener('click', () => {
            dropdownMenu.classList.remove('show');
        });
    }

    // ---- Auto-dismiss flash messages ----
    const flashAlerts = document.querySelectorAll('#flash-alert');
    flashAlerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(30px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // ---- Animated Counter ----
    const counters = document.querySelectorAll('[data-counter]');
    if (counters.length > 0) {
        const observerOptions = { threshold: 0.5 };
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        counters.forEach(counter => counterObserver.observe(counter));
    }

    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-counter'));
        const suffix = element.getAttribute('data-suffix') || '';
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current).toLocaleString() + suffix;
        }, 16);
    }

    // ---- Scroll Animations ----
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    if (animateElements.length > 0) {
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                    scrollObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        animateElements.forEach(el => {
            el.style.opacity = '0';
            scrollObserver.observe(el);
        });
    }

    // ---- Ticket Counter ----
    const ticketMinus = document.getElementById('ticketMinus');
    const ticketPlus = document.getElementById('ticketPlus');
    const ticketCount = document.getElementById('ticketCount');
    const ticketInput = document.getElementById('numTickets');
    const pricePerTicket = document.getElementById('pricePerTicket');
    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('totalAmount');
    const totalHidden = document.getElementById('totalAmountHidden');

    if (ticketMinus && ticketPlus && ticketCount) {
        const maxTickets = parseInt(ticketCount.getAttribute('data-max') || '10');
        const price = parseFloat(pricePerTicket?.getAttribute('data-price') || '0');

        ticketMinus.addEventListener('click', () => {
            let count = parseInt(ticketCount.textContent);
            if (count > 1) {
                count--;
                updateTicketCount(count, price);
            }
        });

        ticketPlus.addEventListener('click', () => {
            let count = parseInt(ticketCount.textContent);
            if (count < maxTickets) {
                count++;
                updateTicketCount(count, price);
            }
        });
    }

    function updateTicketCount(count, price) {
        ticketCount.textContent = count;
        if (ticketInput) ticketInput.value = count;
        const total = count * price;
        if (subtotalEl) subtotalEl.textContent = '₹' + total.toFixed(2);
        if (totalEl) totalEl.textContent = '₹' + total.toFixed(2);
        if (totalHidden) totalHidden.value = total.toFixed(2);
    }

    // ---- Payment Method Selection ----
    const paymentMethods = document.querySelectorAll('.payment-method');
    paymentMethods.forEach(method => {
        method.addEventListener('click', () => {
            paymentMethods.forEach(m => m.classList.remove('selected'));
            method.classList.add('selected');
            const radio = method.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });

    // ---- Booking Form Submit with Loading ----
    const bookingForm = document.getElementById('bookingForm');
    const loadingOverlay = document.getElementById('loadingOverlay');

    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            // Check if payment method is selected
            const paymentSelected = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentSelected) {
                e.preventDefault();
                alert('Please select a payment method.');
                return;
            }

            // Show loading overlay
            if (loadingOverlay) {
                loadingOverlay.classList.add('show');
            }
        });
    }

    // ---- Confirmation Modal ----
    window.showModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('show');
    };

    window.hideModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.remove('show');
    };

    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
    });

    // ---- Live Search for Events ----
    const searchInput = document.getElementById('eventSearch');
    const eventCards = document.querySelectorAll('.event-card');

    if (searchInput && eventCards.length > 0) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            eventCards.forEach(card => {
                const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                const text = card.querySelector('.card-text')?.textContent.toLowerCase() || '';
                const match = title.includes(query) || text.includes(query);
                card.style.display = match ? '' : 'none';
            });
        });
    }

    // ---- Category Filter ----
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            const form = this.closest('form');
            if (form) form.submit();
        });
    }

    // ---- Smooth Scroll for anchor links ----
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ---- Print Ticket ----
    window.printTicket = function() {
        window.print();
    };

    // ---- Confirmation Helpers ----
    window.confirmAction = function(url, message = 'Are you sure you want to perform this action?') {
        if (confirm(message)) {
            window.location.href = url;
        }
    };

    window.confirmDelete = function(url, message = 'Are you sure you want to delete this item? This action cannot be undone.') {
        if (confirm(message)) {
            window.location.href = url;
        }
    };

});
