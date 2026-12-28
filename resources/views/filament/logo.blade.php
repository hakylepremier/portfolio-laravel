@auth
    <span class="flex items-center gap-3 text-base font-semibold tracking-normal text-paper">
        <img src="{{ Vite::asset('resources/images/logo/haky-logo-small-dark.svg') }}" alt="" width="31" height="36">
        Humphrey Yeboah
    </span>
@else
    <img src="{{ Vite::asset('resources/images/logo/haky-logo.svg') }}" alt="Humphrey Yeboah" class="mx-auto h-28">
@endauth
