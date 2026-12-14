const menuButton = document.querySelector('#menu-toggle');
const sidebar = document.querySelector('#sidebar');
const backdrop = document.querySelector('#sidebar-backdrop');
const collapseButton = document.querySelector('#sidebar-collapse-toggle');
const globalSearch = document.querySelector('#global-search');
const desktopQuery = window.matchMedia('(min-width: 1024px)');

function toggleMenu(open) {
    sidebar?.classList.toggle('-translate-x-full', !open);
    backdrop?.classList.toggle('hidden', !open);
    menuButton?.setAttribute('aria-expanded', String(open));
}

function syncDesktopSidebar() {
    if (!desktopQuery.matches) return;

    const collapsed = localStorage.getItem('supportdesk.sidebar.collapsed') === 'true';
    document.body.classList.toggle('sidebar-collapsed', collapsed);
    collapseButton?.setAttribute('aria-expanded', String(!collapsed));
    collapseButton?.setAttribute('aria-label', collapsed ? 'Développer le menu' : 'Réduire le menu');
    collapseButton?.setAttribute('title', collapsed ? 'Développer le menu' : 'Réduire le menu');
    toggleMenu(false);
}

menuButton?.addEventListener('click', () => {
    toggleMenu(sidebar?.classList.contains('-translate-x-full'));
});

backdrop?.addEventListener('click', () => toggleMenu(false));

collapseButton?.addEventListener('click', () => {
    const collapsed = document.body.classList.toggle('sidebar-collapsed');
    localStorage.setItem('supportdesk.sidebar.collapsed', String(collapsed));
    collapseButton.setAttribute('aria-expanded', String(!collapsed));
    collapseButton.setAttribute('aria-label', collapsed ? 'Développer le menu' : 'Réduire le menu');
    collapseButton.setAttribute('title', collapsed ? 'Développer le menu' : 'Réduire le menu');
});

window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') toggleMenu(false);

    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k' && globalSearch) {
        event.preventDefault();
        globalSearch.focus();
    }
});

const searchShortcut = globalSearch?.parentElement?.querySelector('kbd');
if (searchShortcut) {
    searchShortcut.textContent = navigator.platform.includes('Mac') ? '⌘ K' : 'Ctrl K';
}

window.addEventListener('resize', syncDesktopSidebar);
syncDesktopSidebar();
