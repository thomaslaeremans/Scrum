console.log('Filter sidebar JS loaded');

// --- Cascade checkboxes + auto-submit ---
function cascadeCheck(selector) {
    document.querySelectorAll(selector).forEach(cb => {
        cb.addEventListener('change', function () {
            const targetId = this.dataset.target;
            const container = document.getElementById(targetId);
            if (container) {
                container.querySelectorAll('input[type="checkbox"]').forEach(child => {
                    child.checked = this.checked;
                });
            }
            // Sidebar open houden bij filteren
            localStorage.setItem('sidebarOpen', 'true');
            document.getElementById('filterForm').submit();
        });
    });
}

// --- Toggle expand/inklap + state onthouden ---
function toggleCategory(containerId, iconId) {
    const container = document.getElementById(containerId);
    const icon = document.getElementById(iconId);

    if (container.classList.contains('hidden')) {
        container.classList.remove('hidden');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
        localStorage.setItem(containerId, 'open');
    } else {
        container.classList.add('hidden');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
        localStorage.removeItem(containerId);
    }
}

// --- Sidebar toggle + overlay + state onthouden ---
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const isOpen = !sidebar.classList.contains('-translate-x-full');

    if (isOpen) {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        localStorage.removeItem('sidebarOpen');
    } else {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        localStorage.setItem('sidebarOpen', 'true');
    }
}

// --- Globaal beschikbaar maken ---
window.toggleSidebar = toggleSidebar;
window.toggleCategory = toggleCategory;

// --- Directe init-fix: sidebar state herstellen vóór Tailwind transities ---
(function immediateSidebarFix() {
    if (localStorage.getItem('sidebarOpen') === 'true' && window.innerWidth < 1024) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        if (sidebar) sidebar.classList.remove('-translate-x-full');
        if (overlay) overlay.classList.remove('hidden');
    }
})();

// --- Bij pagina-reload: expand-state + event listeners ---
document.addEventListener('DOMContentLoaded', function () {
    // Herstel categorieën die open stonden
    document.querySelectorAll('[id^="cat-"]').forEach(container => {
        if (localStorage.getItem(container.id) === 'open') {
            container.classList.remove('hidden');
            const icon = document.getElementById('icon-' + container.id);
            if (icon) {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        }
    });

    // Cascade + auto-submit
    cascadeCheck('.head');
    cascadeCheck('.sub');

    // Alle checkboxes auto-submitten
    document.querySelectorAll('#filterForm input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', function () {
            localStorage.setItem('sidebarOpen', 'true');
            document.getElementById('filterForm').submit();
        });
    });

    // Prijsvelden auto-submitten bij focus-out
    ['price-min-input', 'price-max-input'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('blur', function () {
                localStorage.setItem('sidebarOpen', 'true');
                document.getElementById('filterForm').submit();
            });
        }
    });

    // Filter resultaten knop → overlay sluiten
    const filterBtn = document.getElementById('filterSubmitBtn');
    if (filterBtn) {
        filterBtn.addEventListener('click', function () {
            localStorage.removeItem('sidebarOpen'); // overlay mag sluiten
        });
    }

    // Verwijder no-transition class zodat transities weer werken
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.remove('no-transition');
    }
});

// Scrollpositie onthouden vóór submit/reload
window.addEventListener('beforeunload', function () {
    localStorage.setItem('scrollPosition', window.scrollY);
});

// Scrollpositie herstellen na reload
document.addEventListener('DOMContentLoaded', function () {
    const scrollPos = localStorage.getItem('scrollPosition');
    if (scrollPos) {
        window.scrollTo(0, parseInt(scrollPos, 10));
        localStorage.removeItem('scrollPosition'); // optioneel: éénmalig gebruiken
    }
});