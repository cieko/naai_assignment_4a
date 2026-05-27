const bodyElement = document.body;
const sidebarToggleButton = document.getElementById('sidebarToggleButton');
const sidebarCloseButton = document.getElementById('sidebarCloseButton');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');

const closeSidebar = () => {
    bodyElement.classList.remove('sidebar-open');
};

const openSidebar = () => {
    bodyElement.classList.add('sidebar-open');
};

if (sidebarToggleButton) {
    sidebarToggleButton.addEventListener('click', openSidebar);
}

if (sidebarCloseButton) {
    sidebarCloseButton.addEventListener('click', closeSidebar);
}

if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', closeSidebar);
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && bodyElement.classList.contains('sidebar-open')) {
        closeSidebar();
    }
});

window.addEventListener('resize', () => {
    if (window.innerWidth > 1100) {
        closeSidebar();
    }
});
