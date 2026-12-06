// JavaScript minimal (cahier : menu mobile, accordéon FAQ, filtres uniquement).
// Police Inter, servie depuis le serveur (aucun appel à un service tiers).
import '@fontsource-variable/inter';

document.addEventListener('DOMContentLoaded', () => {
    const bouton = document.querySelector('[data-menu-bouton]');
    const menu = document.querySelector('[data-menu]');

    if (bouton && menu) {
        bouton.addEventListener('click', () => {
            const ouvert = bouton.getAttribute('aria-expanded') === 'true';
            bouton.setAttribute('aria-expanded', String(!ouvert));
            menu.hidden = ouvert;
        });
    }
});
