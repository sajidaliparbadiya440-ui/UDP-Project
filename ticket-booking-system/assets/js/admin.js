/**
 * Admin Panel JavaScript
 * Ticket Booking System
 */

document.addEventListener('DOMContentLoaded', function() {

    // ---- Sidebar Toggle ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const adminSidebar = document.getElementById('adminSidebar');
    const adminMain = document.getElementById('adminMain');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.add('show');
        });
    }

    if (sidebarClose && adminSidebar) {
        sidebarClose.addEventListener('click', () => {
            adminSidebar.classList.remove('show');
        });
    }

    // Close sidebar on click outside on mobile
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 && adminSidebar && adminSidebar.classList.contains('show')) {
            if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                adminSidebar.classList.remove('show');
            }
        }
    });

    // ---- Auto-dismiss Flash Alerts ----
    const adminAlerts = document.querySelectorAll('.admin-flash .alert');
    adminAlerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(30px)';
            alert.style.transition = 'all 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // ---- Live Table Search ----
    const adminSearch = document.getElementById('adminSearch');
    const adminTableRows = document.querySelectorAll('.admin-table tbody tr');

    if (adminSearch && adminTableRows.length > 0) {
        adminSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            adminTableRows.forEach(row => {
                let match = false;
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.textContent.toLowerCase().includes(query)) {
                        match = true;
                    }
                });
                // Exclude action buttons from search matches if needed, but simple search is usually fine
                row.style.display = match ? '' : 'none';
            });
        });
    }

    // ---- Confirm Deletion Helper ----
    window.confirmDelete = function(url, message = 'Are you sure you want to delete this item? This action cannot be undone.') {
        if (confirm(message)) {
            window.location.href = url;
        }
    };

    // ---- Confirm Action Helper ----
    window.confirmAction = function(url, message = 'Are you sure you want to perform this action?') {
        if (confirm(message)) {
            window.location.href = url;
        }
    };

});
