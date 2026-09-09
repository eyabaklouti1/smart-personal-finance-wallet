<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Informations du profil
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Modifiez les informations de votre compte.
        </p>
    </header>

    <form
        method="post"
        action="{{ route('profile.update') }}"
        class="mt-6 space-y-6"
    >
        @csrf
        @method('patch')


        {{-- Nom --}}
        <div>
            <x-input-label
                for="nom"
                :value="__('Nom')"
            />

            <x-text-input
                id="nom"
                name="nom"
                type="text"
                class="mt-1 block w-full"
                :value="old('nom', $user->nom)"
                required
                autofocus
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('nom')"
            />
        </div>


        {{-- Prénom --}}
        <div>
            <x-input-label
                for="prenom"
                :value="__('Prénom')"
            />

            <x-text-input
                id="prenom"
                name="prenom"
                type="text"
                class="mt-1 block w-full"
                :value="old('prenom', $user->prenom)"
                required
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('prenom')"
            />
        </div>


        {{-- Email --}}
        <div>
            <x-input-label
                for="email"
                :value="__('Email')"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('email')"
            />
        </div>


        {{-- Informations financières uniquement User --}}
        @if($user->isUtilisateur())

            <div>
                <x-input-label
                    for="revenu_mensuel"
                    :value="__('Revenu mensuel')"
                />

                <x-text-input
                    id="revenu_mensuel"
                    name="revenu_mensuel"
                    type="number"
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full"
                    :value="old(
                        'revenu_mensuel',
                        $user->revenu_mensuel
                    )"
                    required
                />

                <x-input-error
                    class="mt-2"
                    :messages="$errors->get('revenu_mensuel')"
                />
            </div>


            <div>
                <x-input-label
                    for="solde"
                    :value="__('Solde')"
                />

                <x-text-input
                    id="solde"
                    name="solde"
                    type="number"
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full"
                    :value="old(
                        'solde',
                        $user->solde
                    )"
                    required
                />

                <x-input-error
                    class="mt-2"
                    :messages="$errors->get('solde')"
                />
            </div>

        @endif


        <div class="flex items-center gap-4">

            <x-primary-button>
                Enregistrer
            </x-primary-button>

            @if (session('status') === 'profile-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    Enregistré.
                </p>

            @endif

        </div>

    </form>
</section>