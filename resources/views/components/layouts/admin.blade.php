@props(['title' => null])
<x-layouts.app :title="$title" noindex>
    <div class="min-h-screen bg-neutral-cream md:flex">
        <aside class="bg-primary text-white md:w-60 md:shrink-0">
            <div
                class="flex items-center justify-between gap-4 px-4 py-4 md:flex-col md:items-stretch md:gap-8 md:px-5 md:py-6">
                <a href="{{ route('admin.requests.index') }}" aria-label="SparkNest admin">
                    <x-landing.logo light />
                </a>

                <nav class="flex items-center gap-2 md:flex-col md:items-stretch" aria-label="Admin">
                    <a href="{{ route('admin.requests.index') }}" @class([
                        'inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium hover:bg-white/10',
                        'bg-white/10' => request()->routeIs('admin.requests.*'),
                    ])>Requests</a>

                    <a href="{{ route('admin.services.index') }}" @class([
                        'inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium hover:bg-white/10',
                        'bg-white/10' => request()->routeIs('admin.services.*'),
                    ])>Services</a>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex min-h-11 w-full items-center rounded-lg px-3 text-left text-sm font-medium hover:bg-white/10">
                            Log out
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <main class="min-w-0 flex-1 p-4 sm:p-6 md:p-8">
            {{ $slot }}
        </main>
    </div>
</x-layouts.app>
