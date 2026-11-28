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

            <div>

                <h1
                    class="
                        text-xl
                        font-semibold
                        text-ink
                    "
                >
                    Gestion des catégories globales
                </h1>

                <p
                    class="
                        mt-1
                        text-sm
                        text-muted
                    "
                >
                    {{ $categories->total() }}
                    catégorie(s) disponible(s)
                    pour tous les utilisateurs
                </p>

            </div>


            <a
                href="{{ route('admin.categories-globales.create') }}"
                class="btn-primary"
            >
                + Ajouter une catégorie
            </a>

        </div>

    </x-slot>



    <div class="space-y-6">

        <x-flash-messages />


        



        <section
            class="
                app-card
                overflow-hidden
            "
        >

            <div class="overflow-x-auto">

                <table
                    class="
                        min-w-full
                        text-sm
                    "
                >

                    <thead
                        class="
                            border-b
                            border-line/60
                            bg-white/40
                            text-left
                            text-muted
                        "
                    >

                        <tr>

                            <th class="px-6 py-4 font-medium">
                                Nom
                            </th>

                            <th class="px-6 py-4 font-medium">
                                Utilisation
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

                        @forelse ($categories as $categorie)

                            <tr
                                class="
                                    border-b
                                    border-line/50
                                    last:border-0
                                "
                            >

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


                                <td
                                    class="
                                        px-6
                                        py-4
                                        text-muted
                                    "
                                >
                                    {{
                                        $categorie
                                            ->transactions_count
                                    }}

                                    transaction(s)
                                </td>


                                
                                <td class="whitespace-nowrap px-6 py-4 text-right">

                                    @if ($categorie->is_system)

                                        <span
                                            class="
                                                inline-flex
                                                rounded-full
                                                bg-violet-soft
                                                px-3
                                                py-1
                                                text-xs
                                                font-medium
                                                text-violet
                                            "
                                        >
                                            Catégorie système
                                        </span>

                                    @else

                                        <a
                                            href="{{ route('admin.categories-globales.edit', $categorie) }}"
                                            class="font-medium text-primary hover:underline"
                                        >
                                            Modifier
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.categories-globales.destroy', $categorie) }}"
                                            class="ml-3 inline"
                                            onsubmit="return confirm('Supprimer cette catégorie globale ?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="font-medium text-danger hover:underline"
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    @endif

                                </td>


                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="3"
                                    class="
                                        px-6
                                        py-12
                                        text-center
                                        text-muted
                                    "
                                >
                                    Aucune catégorie trouvée.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div
                class="
                    border-t
                    border-line/60
                    px-6
                    py-4
                "
            >
                {{ $categories->links() }}
            </div>

        </section>

    </div>

</x-app-layout>