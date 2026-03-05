import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Start Alpine after DOM is ready so all x-data and directives are available
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

function init() {
    Alpine.start();
    closeProfileDropdownOnClickOutside();
    setupSidebarToggle();
    setupMobileSidebar();
}

// Mobile: open/close sidebar with hamburger and overlay/close button (works without Alpine)
function setupMobileSidebar() {
    const app = document.getElementById('dashboard-app');
    if (!app) return;

    document.querySelectorAll('[data-sidebar-open]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            app.classList.add('sidebar-mobile-open');
        });
    });

    function closeMobileSidebar() {
        app.classList.remove('sidebar-mobile-open');
    }

    document.querySelectorAll('[data-sidebar-close]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            closeMobileSidebar();
        });
    });
}

// Vanilla JS sidebar collapse so it works even when Alpine doesn't update the DOM
function setupSidebarToggle() {
    const app = document.getElementById('dashboard-app');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    if (!app || !toggle) return;

    toggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        app.classList.toggle('sidebar-collapsed');
        // Keep Alpine in sync if it exists (for mobile drawer state, etc.)
        if (window.Alpine && app.__x) {
            const data = Alpine.$data(app);
            if (data && typeof data.sidebarExpanded === 'boolean') {
                data.sidebarExpanded = !data.sidebarExpanded;
            }
        }
    }, true);
}

// Close native <details> profile dropdown when clicking outside
function closeProfileDropdownOnClickOutside() {
    document.addEventListener('click', function (e) {
        const dropdown = document.querySelector('[data-profile-dropdown]');
        if (!dropdown) return;
        const details = dropdown.querySelector('details');
        if (!details || !details.open) return;
        if (dropdown.contains(e.target)) return;
        details.removeAttribute('open');
    });
}
