<x-app-layout>

    <x-slot name="header">

        <div
            class="
                flex
                flex-col
                gap-4
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >

            {{-- TITRE --}}
            <div>

                <h1
                    class="
                        text-xl
                        font-semibold
                        text-ink
                    "
                >
                    Mes catégories
                </h1>


                <p
                    class="
                        mt-1
                        text-sm
                        text-muted
                    "
                >
                    {{ $categories->count() }}
                    catégorie(s) personnalisée(s)
                </p>

            </div>


            {{-- AJOUT --}}
            <a
                href="{{ route(
                    'categories-personnalisees.create'
                ) }}"
                class="btn-primary"
            >
                + Créer une catégorie
            </a>

        </div>

    </x-slot>



    <div class="space-y-6">


        {{-- ===================================================== --}}
        {{-- MESSAGE SUCCÈS --}}
        {{-- ===================================================== --}}

        @if (session('success'))

            <div
                class="
                    rounded-2xl
                    border-l-4
                    border-primary
                    bg-primary-soft
                    px-5
                    py-4
                    text-sm
                    text-primary
                "
            >
                {{ session('success') }}
            </div>

        @endif



        {{-- ===================================================== --}}
        {{-- ERREUR SUPPRESSION --}}
        {{-- ===================================================== --}}

        @error('categorie')

            <div
                class="
                    rounded-2xl
                    border-l-4
                    border-danger
                    bg-danger-soft
                    px-5
                    py-4
                    text-sm
                    text-danger
                "
            >
                {{ $message }}
            </div>

        @enderror



        {{-- ===================================================== --}}
        {{-- TABLEAU --}}
        {{-- ===================================================== --}}

        <section
            class="
                app-card
                overflow-hidden
            "
        >


            {{-- En-tête --}}
            <div
                class="
                    border-b
                    border-line/60
                    p-6
                "
            >

                <h2
                    class="
                        font-semibold
                        text-ink
                    "
                >
                    Catégories personnalisées
                </h2>


                <p
                    class="
                        mt-1
                        text-sm
                        text-muted
                    "
                >
                    Crée les catégories qui correspondent
                    à tes habitudes de dépenses et de revenus.
                </p>

            </div>



            {{-- Aucun résultat --}}
            @if ($categories->isEmpty())

                <div
                    class="
                        p-12
                        text-center
                    "
                >

                    <div
                        class="
                            mx-auto
                            flex
                            h-12
                            w-12
                            items-center
                            justify-center
                            rounded-2xl
                            bg-primary-soft
                            text-xl
                            text-primary
                        "
                    >
                        +
                    </div>


                    <h3
                        class="
                            mt-4
                            font-semibold
                            text-ink
                        "
                    >
                        Aucune catégorie personnalisée
                    </h3>


                    <p
                        class="
                            mx-auto
                            mt-2
                            max-w-md
                            text-sm
                            text-muted
                        "
                    >
                        Tu peux créer tes propres catégories
                        pour mieux organiser tes transactions.
                    </p>


                    <a
                        href="{{ route(
                            'categories-personnalisees.create'
                        ) }}"
                        class="
                            btn-primary
                            mt-6
                        "
                    >
                        Créer ma première catégorie
                    </a>

                </div>


            @else

                {{-- TABLE --}}
                <div class="overflow-x-auto">

                    <table
                        class="
                            min-w-full
                            text-sm
                        "
                    >

                        <thead
                            class="
                                bg-white/40
                                text-left
                                text-muted
                            "
                        >

                            <tr>

                                <th
                                    class="
                                        px-6
                                        py-4
                                        font-medium
                                    "
                                >
                                    Nom
                                </th>


                                <th
                                    class="
                                        px-6
                                        py-4
                                        font-medium
                                    "
                                >
                                    Type
                                </th>


                                <th
                                    class="
                                        px-6
                                        py-4
                                        text-right
                                        font-medium
                                    "
                                >
                                    Actions
                                </th>

                            </tr>

                        </thead>



                        <tbody>

                            @foreach (
                                $categories
                                as $categorie
                            )

                                <tr
                                    class="
                                        border-t
                                        border-line/50
                                        transition
                                        hover:bg-white/30
                                    "
                                >

                                    {{-- NOM --}}
                                    <td
                                        class="
                                            px-6
                                            py-4
                                            font-medium
                                            text-ink
                                        "
                                    >
                                        {{ $categorie->nom }}
                                    </td>



                                    {{-- TYPE --}}
                                    <td class="px-6 py-4">

                                        <span
                                            class="
                                                inline-flex
                                                rounded-full
                                                bg-primary-soft
                                                px-3
                                                py-1
                                                text-xs
                                                font-medium
                                                text-primary
                                            "
                                        >
                                            Personnalisée
                                        </span>

                                    </td>



                                    {{-- ACTIONS --}}
                                    <td
                                        class="
                                            whitespace-nowrap
                                            px-6
                                            py-4
                                            text-right
                                        "
                                    >

                                        {{-- MODIFIER --}}
                                        <a
                                            href="{{ route(
                                                'categories-personnalisees.edit',
                                                $categorie
                                            ) }}"
                                            class="
                                                font-medium
                                                text-primary
                                                hover:underline
                                            "
                                        >
                                            Modifier
                                        </a>



                                        {{-- SUPPRIMER --}}
                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'categories-personnalisees.destroy',
                                                $categorie
                                            ) }}"
                                            class="ml-4 inline"
                                            onsubmit="
                                                return confirm(
                                                    'Voulez-vous vraiment supprimer cette catégorie ?'
                                                )
                                            "
                                        >

                                            @csrf
                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="
                                                    font-medium
                                                    text-danger
                                                    hover:underline
                                                "
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

    </div>

</x-app-layout>