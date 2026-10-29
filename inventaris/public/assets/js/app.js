'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('navbarToggle');
    const menu = document.getElementById('navbarMenu');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute(
            'aria-label',
            isOpen ? 'Tutup navigasi' : 'Buka navigasi'
        );
        toggle.textContent = isOpen ? '✕' : '☰';
    });
});