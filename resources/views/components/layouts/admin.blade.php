@props(['title' => null])
@php
    $items = [
        ['label' => 'Requests', 'route' => 'admin.requests.index', 'match' => 'admin.requests.*', 'icon' => 'inbox'],
        ['label' => 'Services', 'route' => 'admin.services.index', 'match' => 'admin.services.*', 'icon' => 'grid'],
    ];
    // Ponsel: ikon di atas tulisan (bilah bawah). Laptop: ikon di kiri tulisan (sidebar).
    $itemBase = 'relative flex min-h-14 w-full flex-col items-center justify-center gap-0.5 text-[11px] font-medium transition-[color,background-color,transform] duration-200 active:scale-95 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-accent md:min-h-11 md:flex-row md:justify-start md:gap-3 md:rounded-lg md:px-3 md:text-sm md:active:scale-[0.98]';
@endphp
<x-layouts.app :title="$title" noindex>
    <div class="min-h-screen bg-neutral-cream md:flex">
        <aside class="sticky top-0 z-40 bg-primary text-white shadow-sm md:flex md:h-screen md:w-60 md:shrink-0 md:flex-col md:self-start md:shadow-none">
            {{-- Ponsel: hanya logo. Laptop: logo di atas sidebar. --}}
            <div class="flex h-14 items-center px-4 md:h-auto md:px-5 md:py-6">
                <a href="{{ route('admin.requests.index') }}" aria-label="SparkNest admin">
                    <x-landing.logo light />
                </a>
            </div>

            {{-- Ponsel: bilah menu menempel di bawah layar. Laptop: daftar di sidebar. --}}
            <nav aria-label="Admin"
                 class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-white/10 bg-primary pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_12px_rgba(0,0,0,0.12)]
                        md:static md:z-auto md:flex md:flex-1 md:flex-col md:gap-1 md:border-0 md:px-3 md:pb-6 md:shadow-none">
                @foreach ($items as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                       @class([$itemBase, 'text-accent md:bg-white/10' => $active, 'text-white/70 hover:text-white md:hover:bg-white/10' => ! $active])>
                        @if ($active)
                            <span class="nav-indicator absolute inset-x-6 top-0 h-0.5 rounded-full bg-accent md:hidden" aria-hidden="true"></span>
                        @endif
                        <x-admin.icon :name="$item['icon']" class="size-6" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                {{-- Tanpa JavaScript, tombol ini langsung keluar. Dengan JavaScript, muncul konfirmasi dulu. --}}
                <form method="POST" action="{{ route('admin.logout') }}" data-logout-form class="md:mt-auto">
                    @csrf
                    <button type="submit" class="{{ $itemBase }} text-white/70 hover:text-white md:hover:bg-white/10">
                        <x-admin.icon name="logout" class="size-6" />
                        <span>Log out</span>
                    </button>
                </form>
            </nav>
        </aside>

        <main class="page-enter min-w-0 flex-1 p-4 pb-24 sm:p-6 sm:pb-24 md:p-8">
            {{ $slot }}
        </main>
    </div>

    {{-- Pop-up pesan: ponsel di bawah navbar atas, laptop di pojok kanan atas. --}}
    <div class="pointer-events-none fixed inset-x-4 top-[4.25rem] z-[60] flex flex-col items-center gap-2 md:inset-x-auto md:right-6 md:top-6 md:items-end">
        @if (session('success'))
            <x-admin.toast :message="session('success')" />
        @endif
        @stack('toasts')
    </div>

    {{-- Konfirmasi keluar --}}
    <dialog data-logout-dialog aria-labelledby="logout-title"
            class="modal m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-0 text-ink shadow-2xl backdrop:bg-black/40">
        <div class="p-6">
            <h2 id="logout-title" class="text-xl">Log out?</h2>
            <p class="mt-2 text-sm text-ink/70">You will need to sign in again to manage requests and services.</p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-dialog-close
                        class="btn-motion inline-flex min-h-11 items-center rounded-lg px-4 text-sm font-semibold text-secondary ring-1 ring-secondary/40 hover:bg-secondary/5">Cancel</button>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="btn-motion inline-flex min-h-11 items-center rounded-lg bg-accent px-4 text-sm font-semibold text-primary hover:brightness-95">Log out</button>
                </form>
            </div>
        </div>
    </dialog>
</x-layouts.app>
