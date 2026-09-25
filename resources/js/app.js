import Alpine from 'alpinejs';

window.Alpine = Alpine;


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
                        'Content-Type':
                            'application/json',

                        'Accept':
                            'application/json',

                        'X-Requested-With':
                            'XMLHttpRequest',

                        'X-CSRF-TOKEN':
                            csrfToken,
                    },

                    body: JSON.stringify({
                        nom: nom,
                    }),
                }
            );


            const data =
                await response.json();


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

            const select =
                document.getElementById(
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

            let personalGroup =
                document.getElementById(
                    'personal-categories-group'
                );


            if (!personalGroup) {

                personalGroup =
                    document.createElement(
                        'optgroup'
                    );

                personalGroup.id =
                    'personal-categories-group';

                personalGroup.label =
                    'Mes catégories';

                select.appendChild(
                    personalGroup
                );
            }



            /*
            |--------------------------------------------------------------------------
            | Ajouter la nouvelle catégorie
            |--------------------------------------------------------------------------
            */

            const option =
                new Option(
                    data.categorie.nom,
                    data.categorie.id,
                    true,
                    true
                );


            personalGroup.appendChild(
                option
            );



            /*
            |--------------------------------------------------------------------------
            | Sélection automatique
            |--------------------------------------------------------------------------
            */

            select.value =
                String(
                    data.categorie.id
                );


            select.dispatchEvent(
                new Event(
                    'change',
                    {
                        bubbles: true,
                    }
                )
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


Alpine.start();