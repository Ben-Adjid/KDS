{{-- Fenêtre de confirmation stylée, affichée quand on quitte une page avec des modifications non enregistrées. --}}
<style>
    #kds-quitter {
        /* Le reset du style de base retire les marges : on centre explicitement la fenêtre. */
        margin: auto;
        border: 0;
        border-radius: 16px;
        padding: 0;
        width: min(420px, calc(100% - 2rem));
        background: #ffffff;
        box-shadow: 0 25px 60px rgb(27 16 71 / 0.35);
        overflow: hidden;
    }
    #kds-quitter::backdrop {
        background: rgb(27 16 71 / 0.45);
        backdrop-filter: blur(3px);
    }
    #kds-quitter .kds-corps {
        border-top: 4px solid #2437c6;
        padding: 1.5rem;
    }
    #kds-quitter h2 {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 700;
        color: #1b1047;
    }
    #kds-quitter p {
        margin: 0.5rem 0 0;
        color: #55517a;
        line-height: 1.5;
    }
    #kds-quitter .kds-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.25rem;
    }
    #kds-quitter button {
        min-height: 2.5rem;
        border-radius: 9999px;
        padding: 0.5rem 1.25rem;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }
    #kds-quitter [data-rester] {
        border: 1px solid #e3e0f0;
        background: #ffffff;
        color: #1b1047;
    }
    #kds-quitter [data-quitter] {
        border: 0;
        background: #b4162e;
        color: #ffffff;
    }
    #kds-quitter button:focus-visible {
        outline: 3px solid #7c2bd6;
        outline-offset: 2px;
    }
</style>

<dialog id="kds-quitter" aria-labelledby="kds-quitter-titre" aria-describedby="kds-quitter-texte">
    <div class="kds-corps">
        <h2 id="kds-quitter-titre">Quitter sans enregistrer ?</h2>
        <p id="kds-quitter-texte">Les modifications faites sur cette page ne seront pas enregistrées.</p>
        <div class="kds-actions">
            <button type="button" data-rester>Rester sur la page</button>
            <button type="button" data-quitter>Quitter</button>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const fenetre = document.getElementById('kds-quitter');

        // Seules les pages de création et de modification d'une fiche sont protégées (pas la connexion, ni les listes).
        const pageDeFiche = /(\/create|\/edit|\/\d+\/edit)\/?$/.test(location.pathname);

        if (!fenetre || !pageDeFiche) {
            return;
        }

        let modifie = false;
        let destination = null;

        // Un champ modifié dans un formulaire marque la page comme non enregistrée.
        const marquer = (evenement) => {
            if (evenement.target.closest('form')) {
                modifie = true;
            }
        };

        document.addEventListener('input', marquer, true);
        document.addEventListener('change', marquer, true);

        // Un envoi du formulaire enregistre les modifications.
        document.addEventListener('submit', () => { modifie = false; }, true);

        // Un lien vers une autre page de l'administration demande confirmation d'abord.
        document.addEventListener('click', (evenement) => {
            const lien = evenement.target.closest('a[href]');

            if (!lien || !modifie) {
                return;
            }

            const href = lien.getAttribute('href');

            if (lien.target === '_blank' || lien.hasAttribute('download') || href.startsWith('#') || lien.origin !== location.origin) {
                return;
            }

            evenement.preventDefault();
            evenement.stopImmediatePropagation();
            destination = lien.href;
            fenetre.showModal();
        }, true);

        fenetre.querySelector('[data-rester]').addEventListener('click', () => {
            destination = null;
            fenetre.close();
        });

        fenetre.querySelector('[data-quitter]').addEventListener('click', () => {
            modifie = false;
            fenetre.close();

            if (destination) {
                location.href = destination;
            }
        });
    })();
</script>
