<div class="space-y-4">

    {{-- Type --}}
    <div>
        <label for="type">
            Type
        </label>

        <select
            name="type"
            id="type"
            required
        >
            <option value="">
                Choisir un type
            </option>

            <option
                value="revenu"
                @selected(
                    old(
                        'type',
                        isset($transaction)
                            ? $transaction->type->value
                            : ''
                    ) === 'revenu'
                )
            >
                Revenu
            </option>

            <option
                value="depense"
                @selected(
                    old(
                        'type',
                        isset($transaction)
                            ? $transaction->type->value
                            : ''
                    ) === 'depense'
                )
            >
                Dépense
            </option>
        </select>

        @error('type')
            <p>
                {{ $message }}
            </p>
        @enderror
    </div>


    {{-- Montant --}}
    <div>
        <label for="montant">
            Montant
        </label>

        <input
            type="number"
            id="montant"
            name="montant"
            step="0.01"
            min="0.01"
            value="{{ old(
                'montant',
                $transaction->montant ?? ''
            ) }}"
            required
        >

        @error('montant')
            <p>
                {{ $message }}
            </p>
        @enderror
    </div>


    {{-- Date --}}
    <div>
        <label for="date">
            Date
        </label>

        <input
            type="date"
            id="date"
            name="date"
            value="{{ old(
                'date',
                isset($transaction)
                    ? $transaction->date->format('Y-m-d')
                    : ''
            ) }}"
            required
        >

        @error('date')
            <p>
                {{ $message }}
            </p>
        @enderror
    </div>


    {{-- Catégorie --}}
    <div>
        <label for="categorie_id">
            Catégorie
        </label>

        <select
            name="categorie_id"
            id="categorie_id"
            required
        >
            <option value="">
                Choisir une catégorie
            </option>

            @foreach ($categories as $categorie)

                <option
                    value="{{ $categorie->id }}"
                    @selected(
                        old(
                            'categorie_id',
                            $transaction->categorie_id ?? ''
                        ) == $categorie->id
                    )
                >
                    {{ $categorie->nom }}

                    @if (
                        $categorie->type->value
                        === 'globale'
                    )
                        - Globale
                    @else
                        - Personnalisée
                    @endif
                </option>

            @endforeach
        </select>

        @error('categorie_id')
            <p>
                {{ $message }}
            </p>
        @enderror
    </div>


    {{-- Description --}}
    <div>
        <label for="description">
            Description
        </label>

        <textarea
            name="description"
            id="description"
            rows="4"
        >{{ old(
            'description',
            $transaction->description ?? ''
        ) }}</textarea>

        @error('description')
            <p>
                {{ $message }}
            </p>
        @enderror
    </div>

</div>