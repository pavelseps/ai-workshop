export function initNavbar() {
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (!menuButton || !mobileMenu) {
        return; // Not on a page with navbar
    }

    menuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });
}
