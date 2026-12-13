@php
    $input =
        'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-base text-ink placeholder:text-gray-400 focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none';
    $activeFilters = collect([$filters['status'] ?? null, $filters['service'] ?? null])
        ->filter()
        ->count();
@endphp
<x-layouts.admin title="Requests">
    <div class="flex flex-wrap items-end justify-between gap-2">
        <h1 class="text-3xl">Requests</h1>
        <p class="text-sm text-ink/70" aria-live="polite">
            {{ $requests->total() }}
            {{ \Illuminate\Support\Str::plural('request', $requests->total()) }}{{ $hasFilters ? ' found' : '' }}
        </p>
    </div>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-secondary/10 px-4 py-3 text-sm font-medium text-secondary" role="status">
            {{ session('success') }}</p>
    @endif
    @if ($errors->any())
        <p class="mt-4 rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger" role="alert">
            Could not update the selected requests. Please try again.
        </p>
    @endif

    {{-- Pencarian + filter. Ponsel: bilah atas yang menempel, filter di bottom sheet. Laptop: kartu seperti sebelumnya. --}}
    <form method="GET" action="{{ route('admin.requests.index') }}" role="search" data-auto-filter
        class="sticky top-0 z-50 -mx-4 mt-4 border-b border-black/5 bg-neutral-cream px-4 py-2 sm:-mx-6 sm:px-6
                 md:static md:z-auto md:mx-0 md:mt-6 md:grid md:grid-cols-3 md:items-center md:gap-3 md:rounded-2xl md:border-0 md:bg-white md:p-4 md:shadow-sm md:ring-1 md:ring-black/5
                 lg:grid-cols-[2fr_1fr_1fr_auto]">

        <div class="flex items-center gap-2 md:contents">
            <div class="min-w-0 flex-1 md:col-span-3 lg:col-span-1">
                <label for="q" class="sr-only">Search by name or email</label>
                <input id="q" name="q" type="search" maxlength="100" value="{{ $filters['q'] ?? '' }}"
                    placeholder="Search name or email" data-auto-search class="{{ $input }}">
            </div>

            <button type="button" data-sheet-open aria-expanded="false" aria-controls="filter-sheet"
                class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-lg bg-white px-4 text-base font-medium text-secondary ring-1 ring-black/10 md:hidden">
                Filters
                @if ($activeFilters > 0)
                    <span
                        class="flex size-6 items-center justify-center rounded-full bg-accent text-xs font-semibold text-primary">{{ $activeFilters }}</span>
                @endif
            </button>
        </div>

        @if ($hasFilters)
            <div class="md:hidden">
                <a href="{{ route('admin.requests.index') }}"
                    class="inline-flex min-h-11 items-center text-sm font-medium text-secondary">Reset search and
                    filters</a>
            </div>
        @endif

        <div data-sheet-backdrop data-sheet-close aria-hidden="true"
            class="invisible fixed inset-0 bg-black/40 opacity-0 transition-[opacity,visibility] duration-300 data-[open]:visible data-[open]:opacity-100 md:hidden">
        </div>

        <div id="filter-sheet" data-sheet role="group" aria-label="Filters"
            class="invisible fixed inset-x-0 bottom-0 translate-y-full space-y-4 rounded-t-2xl bg-white p-4 pb-[calc(1rem+env(safe-area-inset-bottom))] shadow-2xl transition-[transform,visibility] duration-300 ease-out
                    data-[open]:visible data-[open]:translate-y-0
                    md:visible md:contents md:translate-y-0 md:space-y-0">

            <div class="flex items-center justify-between md:hidden">
                <h2 class="text-xl">Filters</h2>
                <button type="button" data-sheet-close aria-label="Close filters"
                    class="inline-flex size-11 items-center justify-center rounded-lg text-ink hover:bg-neutral-cream">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-ink md:sr-only">Status</label>
                <select id="status" name="status" class="{{ $input }}">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\QuoteRequest::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? null) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="service" class="mb-1 block text-sm font-medium text-ink md:sr-only">Service</label>
                <select id="service" name="service" class="{{ $input }}">
                    <option value="">All services</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected((string) ($filters['service'] ?? '') === (string) $service->id)>
                            {{ $service->name }}{{ $service->is_active ? '' : ' (inactive)' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <p class="text-sm text-ink/60 md:hidden">Filters apply as soon as you choose one.</p>
        </div>

        <div class="hidden items-center gap-3 md:flex">
            @if ($hasFilters)
                <a href="{{ route('admin.requests.index') }}"
                    class="text-sm font-medium text-secondary hover:underline">Reset</a>
            @endif
        </div>
    </form>

    {{-- Ponsel: daftar kartu --}}
    <ul class="mt-4 space-y-3 md:hidden">
        @forelse ($requests as $item)
            <li data-card class="group rounded-2xl bg-white shadow-sm ring-1 ring-black/5">
                <div class="flex items-stretch">
                    <label class="flex w-12 shrink-0 cursor-pointer items-center justify-center">
                        <span class="sr-only">Select {{ $item->name }}</span>
                        <input type="checkbox" name="ids[]" value="{{ $item->id }}" form="bulk-form"
                            data-bulk-check class="size-6 rounded border-gray-300 text-secondary focus:ring-secondary">
                    </label>

                    <button type="button" data-card-toggle aria-expanded="false"
                        aria-controls="card-{{ $item->id }}"
                        class="flex min-h-[4.5rem] min-w-0 flex-1 items-center gap-3 py-3 pr-4 text-left">
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span class="truncate font-semibold text-primary">{{ $item->name }}</span>
                                <x-status-badge :status="$item->status" />
                            </span>
                            <span class="mt-1 block text-sm text-ink/80">{{ $item->service->name }}</span>
                            <span
                                class="block text-xs text-ink/60">{{ $item->created_at->format('d M Y, H:i') }}</span>
                        </span>
                        <svg class="size-6 shrink-0 text-secondary transition-transform duration-300 group-data-[open]:rotate-180"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9l6 6 6-6" />
                        </svg>
                    </button>
                </div>

                <div id="card-{{ $item->id }}"
                    class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 ease-out group-data-[open]:grid-rows-[1fr]">
                    <div
                        class="invisible overflow-hidden transition-[visibility] duration-300 group-data-[open]:visible">
                        <dl class="mx-4 divide-y divide-gray-100 border-t border-gray-100 text-sm">
                            <div class="py-2">
                                <dt class="text-xs font-medium text-ink/60">Email</dt>
                                <dd class="break-words"><a href="mailto:{{ $item->email }}"
                                        class="inline-flex min-h-11 items-center text-secondary hover:underline">{{ $item->email }}</a>
                                </dd>
                            </div>
                            <div class="py-3">
                                <dt class="text-xs font-medium text-ink/60">Preferred date</dt>
                                <dd>{{ $item->preferred_date?->format('d M Y') ?? '—' }}</dd>
                            </div>
                            <div class="py-3">
                                <dt class="text-xs font-medium text-ink/60">Home size</dt>
                                <dd>{{ \App\Models\QuoteRequest::HOME_SIZES[$item->home_size] ?? $item->home_size }}
                                </dd>
                            </div>
                            <div class="py-3">
                                <dt class="text-xs font-medium text-ink/60">Message</dt>
                                <dd class="whitespace-pre-line break-words">{{ $item->message ?: '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </li>
        @empty
            <li class="rounded-2xl bg-white px-4 py-10 text-center text-ink/70 shadow-sm ring-1 ring-black/5">
                {{ $hasFilters ? 'No requests match your search or filters.' : 'No quote requests yet.' }}
            </li>
        @endforelse
    </ul>

    {{-- Laptop: tabel (tidak berubah) --}}
    <div class="mt-4 hidden overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-black/5 md:block">
        <table class="min-w-[44rem] w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="text-xs uppercase tracking-wide text-ink/60">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Name</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Service</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Preferred date</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Received</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($requests as $item)
                    <tr class="hover:bg-neutral-cream/60">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.requests.show', $item) }}"
                                class="font-semibold text-secondary hover:underline">{{ $item->name }}</a>
                            <span class="block text-ink/60">{{ $item->email }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $item->service->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $item->preferred_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-ink/70">
                            {{ $item->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-ink/70">
                            {{ $hasFilters ? 'No requests match your search or filters.' : 'No quote requests yet.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $requests->links('vendor.pagination.admin') }}

    {{-- Ruang agar kartu terakhir tidak tertutup bilah aksi massal --}}
    <div class="h-28 md:hidden" aria-hidden="true"></div>

    {{-- Aksi massal (ponsel), di zona jempol --}}
    <form id="bulk-form" method="POST" action="{{ route('admin.requests.bulk-status') }}" data-bulk-bar
        class="invisible fixed inset-x-0 bottom-0 z-40 translate-y-full border-t border-black/10 bg-white p-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] shadow-2xl transition-[transform,visibility] duration-300 ease-out data-[show]:visible data-[show]:translate-y-0 md:hidden">
        @csrf
        @method('PATCH')
        <div class="flex items-center justify-between pb-1">
            <p class="text-sm font-medium text-ink" aria-live="polite"><span data-bulk-count>0</span> selected</p>
            <button type="button" data-bulk-clear
                class="min-h-11 px-2 text-sm font-medium text-secondary">Clear</button>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <button type="submit" name="status" value="replied"
                class="min-h-11 rounded-lg bg-accent px-3 text-base font-semibold text-primary hover:brightness-95">Mark
                as replied</button>
            <button type="submit" name="status" value="new"
                class="min-h-11 rounded-lg border border-secondary px-3 text-base font-semibold text-secondary">Mark as
                new</button>
        </div>
    </form>
</x-layouts.admin>
