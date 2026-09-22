@props([
    'active' => false,
])


<a
    {{ $attributes->merge([
        'class' =>
            $active
                ? 'flex items-center gap-3 rounded-xl bg-ink-soft px-4 py-3 text-sm font-medium text-white transition'
                : 'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#B9D2D6] transition hover:bg-white/10 hover:text-white'
    ]) }}
>

    <span
        @class([
            'h-1.5 w-1.5 rounded-full',
            'bg-white' => $active,
            'bg-[#9FC0C4]' => !$active,
        ])
    ></span>


    {{ $slot }}

</a>