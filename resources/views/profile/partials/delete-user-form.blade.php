<section>


    <header>

        <h2
            class="
                text-lg
                font-semibold
                text-danger
            "
        >
            Supprimer le compte
        </h2>


        <p
            class="
                mt-2
                text-sm
                leading-6
                text-muted
            "
        >
            Cette action supprime définitivement
            ton compte ainsi que les données qui lui
            sont associées.
        </p>

    </header>



    <button
        x-data=""
        x-on:click.prevent="
            $dispatch(
                'open-modal',
                'confirm-user-deletion'
            )
        "
        class="
            mt-5
            inline-flex
            rounded-full
            bg-danger
            px-5
            py-3
            text-sm
            font-semibold
            text-white
            shadow-lg
            transition
            hover:brightness-95
        "
    >
        Supprimer mon compte
    </button>



    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >

        <form
            method="POST"
            action="{{ route('profile.destroy') }}"
            class="p-6"
        >

            @csrf
            @method('delete')


            <h2
                class="
                    text-lg
                    font-semibold
                    text-ink
                "
            >
                Confirmer la suppression
            </h2>


            <p
                class="
                    mt-2
                    text-sm
                    text-muted
                "
            >
                Saisis ton mot de passe
                pour confirmer cette action.
            </p>


            <input
                name="password"
                type="password"
                placeholder="Mot de passe"
                class="
                    app-input
                    mt-5
                "
            >


            @error(
                'password',
                'userDeletion'
            )

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror



            <div
                class="
                    mt-6
                    flex
                    justify-end
                    gap-3
                "
            >

                <button
                    type="button"
                    x-on:click="
                        $dispatch('close')
                    "
                    class="btn-glass"
                >
                    Annuler
                </button>


                <button
                    type="submit"
                    class="
                        rounded-full
                        bg-danger
                        px-5
                        py-3
                        text-sm
                        font-semibold
                        text-white
                    "
                >
                    Supprimer définitivement
                </button>

            </div>

        </form>

    </x-modal>

</section>