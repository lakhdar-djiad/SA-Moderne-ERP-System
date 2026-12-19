// SA Moderne - Socle JS 100 % hors-ligne
window.SAModerne = {
    csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    },
};
