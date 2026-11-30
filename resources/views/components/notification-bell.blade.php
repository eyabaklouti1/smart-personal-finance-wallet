
@auth
    @php
        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();
    @endphp

    <a
        href="{{ route('notifications.index') }}"
        class="
            relative
            inline-flex
            items-center
            gap-3
            rounded-xl
            px-4
            py-3
            text-sm
            font-medium
            text-white
            transition
            hover:bg-white/10
        "
        title="Mes notifications"
        aria-label="Mes notifications"
    >

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10 21h4" />
        </svg>

        <span>Notifications</span>

        @if($unreadCount > 0)
            <span
                class="
                    inline-flex
                    min-w-5
                    h-5
                    items-center
                    justify-center
                    rounded-full
                    bg-red-500
                    px-1
                    text-xs
                    font-bold
                    text-white
                "
            >
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif

    </a>
@endauth
