
import Alpine from 'alpinejs';

import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';


/*
|--------------------------------------------------------------------------
| Initialisation globale
|--------------------------------------------------------------------------
*/

window.Alpine = Alpine;
window.Swal = Swal;


/*
|--------------------------------------------------------------------------
| Création rapide d'une catégorie personnalisée
|--------------------------------------------------------------------------
*/

Alpine.data('quickCategory', () => ({

    open: false,

    name: '',

    loading: false,

    error: '',

    success: '',


    /*
    |--------------------------------------------------------------------------
    | Ouvrir
    |--------------------------------------------------------------------------
    */

    openModal() {

        this.error = '';
        this.success = '';
        this.name = '';

        this.open = true;

        this.$nextTick(() => {

            document
                .getElementById('quick_category_name')
                ?.focus();

        });
    },


    /*
    |--------------------------------------------------------------------------
    | Fermer
    |--------------------------------------------------------------------------
    */

    closeModal() {

        if (this.loading) {
            return;
        }

        this.open = false;
        this.error = '';
        this.success = '';
        this.name = '';
    },


    /*
    |--------------------------------------------------------------------------
    | Créer la catégorie
    |--------------------------------------------------------------------------
    */

    async create(url, csrfToken) {

        this.error = '';
        this.success = '';

        const nom = this.name.trim();

        if (!nom) {

            this.error =
                'Le nom de la catégorie est obligatoire.';

            return;
        }

        this.loading = true;

        try {

            const response = await fetch(
                url,
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },

                    body: JSON.stringify({
                        nom: nom,
                    }),
                }
            );

            const data = await response.json();


            /*
            |--------------------------------------------------------------------------
            | Erreur validation Laravel
            |--------------------------------------------------------------------------
            */

            if (!response.ok) {

                if (response.status === 422) {

                    this.error =
                        data.errors?.nom?.[0]
                        ?? data.message
                        ?? 'Les données saisies sont invalides.';

                    return;
                }

                throw new Error(
                    data.message
                    ?? 'Une erreur est survenue.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Récupérer le dropdown Catégorie
            |--------------------------------------------------------------------------
            */

            const select = document.getElementById(
                'categorie_id'
            );

            if (!select) {

                throw new Error(
                    'Le champ catégorie est introuvable.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Chercher/créer le groupe "Mes catégories"
            |--------------------------------------------------------------------------
            */

            let personalGroup = document.getElementById(
                'personal-categories-group'
            );

            if (!personalGroup) {

                personalGroup = document.createElement(
                    'optgroup'
                );

                personalGroup.id =
                    'personal-categories-group';

                personalGroup.label =
                    'Mes catégories';

                select.appendChild(personalGroup);
            }


            /*
            |--------------------------------------------------------------------------
            | Ajouter la nouvelle catégorie
            |--------------------------------------------------------------------------
            */

            const option = new Option(
                data.categorie.nom,
                data.categorie.id,
                true,
                true
            );

            personalGroup.appendChild(option);


            /*
            |--------------------------------------------------------------------------
            | Sélection automatique
            |--------------------------------------------------------------------------
            */

            select.value = String(data.categorie.id);

            select.dispatchEvent(
                new Event('change', {
                    bubbles: true,
                })
            );


            /*
            |--------------------------------------------------------------------------
            | Succès
            |--------------------------------------------------------------------------
            */

            this.success =
                'Catégorie ajoutée et sélectionnée.';

            this.name = '';

            setTimeout(() => {

                this.open = false;
                this.success = '';

            }, 700);

        }
        catch (error) {

            console.error(error);

            this.error =
                'Impossible de créer la catégorie.';

        }
        finally {

            this.loading = false;
        }
    },

}));


/*
|--------------------------------------------------------------------------
| CONFIRMATIONS SWEETALERT2
|--------------------------------------------------------------------------
|
| Utilisation :
| <form data-swal-confirm ...>
|
*/

document.addEventListener('submit', async function (event) {

    const form = event.target;

    // Vérifier qu'il s'agit d'un formulaire HTML
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    // Traiter uniquement les formulaires concernés
    if (!form.matches('form[data-swal-confirm]')) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Autoriser la soumission après confirmation
    |--------------------------------------------------------------------------
    */

    if (form.dataset.swalConfirmed === 'true') {

        delete form.dataset.swalConfirmed;

        return;
    }

    event.preventDefault();

    // Éviter plusieurs fenêtres de confirmation simultanées
    if (form.dataset.swalPending === 'true') {
        return;
    }

    form.dataset.swalPending = 'true';

    const submitter = event.submitter;

    try {

        const result = await Swal.fire({

            title: form.dataset.swalTitle
                || 'Êtes-vous sûr ?',

            text: form.dataset.swalText
                || 'Voulez-vous vraiment effectuer cette opération ?',

            icon: form.dataset.swalIcon
                || 'warning',

            showCancelButton: true,

            confirmButtonText:
                form.dataset.swalConfirmText
                || 'Confirmer',

            cancelButtonText: 'Annuler',

            reverseButtons: true,

            focusCancel: true,

            confirmButtonColor: '#1B4079',

            cancelButtonColor: '#64748b',

        });


        /*
        |--------------------------------------------------------------------------
        | Confirmation
        |--------------------------------------------------------------------------
        */

        if (result.isConfirmed) {

            form.dataset.swalConfirmed = 'true';

            // Conserver le bouton de soumission initial
            if (submitter && submitter.form === form) {

                form.requestSubmit(submitter);

            } else {

                form.requestSubmit();

            }
        }

    }
    catch (error) {

        console.error(
            'Erreur SweetAlert2 :',
            error
        );

        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Impossible de confirmer cette opération.',
            confirmButtonColor: '#1B4079',
        });

    }
    finally {

        delete form.dataset.swalPending;

    }

});


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS SWEETALERT2
|--------------------------------------------------------------------------
|
| Récupérer les messages Flash envoyés par Laravel.
|
*/

function showFlashMessages() {

    const flash = document.querySelector(
        '[data-swal-flash]'
    );

    if (!flash) {
        return;
    }

    Swal.fire({

        icon: flash.dataset.icon || 'success',

        title: flash.dataset.title || 'Notification',

        text: flash.dataset.message
            || 'Opération effectuée.',

        confirmButtonText: 'Compris',

        confirmButtonColor: '#1B4079',

    });

}


/*
|--------------------------------------------------------------------------
| Affichage après chargement de la page
|--------------------------------------------------------------------------
*/

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        showFlashMessages,
        { once: true }
    );

} else {

    showFlashMessages();

}


/*
|--------------------------------------------------------------------------
| Démarrage Alpine.js
|--------------------------------------------------------------------------
*/

Alpine.start();
