// Animations et petites interactions communes à toutes les pages.

document.addEventListener('DOMContentLoaded', () => {
    // Apparition des blocs au défilement
    const reveals = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        reveals.forEach(element => observer.observe(element));
    } else {
        reveals.forEach(element => element.classList.add('is-visible'));
    }

    // Ombre sous l'en-tête quand on fait défiler
    const header = document.getElementById('siteHeader');
    const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Onglets Connexion / Inscription
    const tabs = document.querySelector('[data-tabs]');

    if (tabs) {
        const select = name => {
            tabs.querySelectorAll('[role="tab"]').forEach(tab => {
                const active = tab.dataset.tab === name;
                tab.setAttribute('aria-selected', String(active));
                document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
            });
        };

        tabs.addEventListener('click', event => {
            const tab = event.target.closest('[data-tab]');
            const link = event.target.closest('[data-tab-link]');

            if (tab) select(tab.dataset.tab);
            if (link) {
                event.preventDefault();
                select(link.dataset.tabLink);
            }
        });
    }

    // Afficher / masquer le mot de passe
    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const input = button.previousElementSibling;
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.textContent = visible ? 'Afficher' : 'Masquer';
            button.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
        });
    });

    // Page commande : frais de port et adresse selon le mode de livraison
    const checkout = document.querySelector('[data-checkout]');

    if (checkout) {
        const format = value => `${value.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} €`;
        const sousTotal = Number(checkout.querySelector('[data-sous-total]').dataset.sousTotal);
        const fraisAffiche = checkout.querySelector('[data-frais-affiche]');
        const totalAffiche = checkout.querySelector('[data-total-affiche]');
        const adresse = checkout.querySelector('[data-address-fields]');
        const retrait = checkout.querySelector('[data-pickup-info]');

        const update = () => {
            const choix = checkout.querySelector('input[data-frais]:checked');
            if (!choix) return;

            const frais = Number(choix.dataset.frais);
            fraisAffiche.textContent = frais === 0 ? 'Offerte' : format(frais);
            totalAffiche.textContent = format(sousTotal + frais);

            const estRetrait = choix.value === 'retrait';
            adresse.hidden = estRetrait;
            retrait.hidden = !estRetrait;
        };

        checkout.addEventListener('change', update);
        update();
    }
});

// Tri des produits : la liste se met à jour dès qu'on change le choix
document.addEventListener('change', event => {
    const form = event.target.closest('form[data-auto-submit]');
    if (form) form.submit();
});
