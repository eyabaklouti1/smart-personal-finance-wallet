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


@if (session('error'))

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
        {{ session('error') }}
    </div>

@endif