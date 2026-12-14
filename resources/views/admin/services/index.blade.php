@php
    $badge = fn(bool $active) => $active ? 'bg-secondary text-white' : 'bg-gray-200 text-ink';
@endphp
<x-layouts.admin title="Services">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-3xl">Services</h1>
        <x-button :href="route('admin.services.create')">Add service</x-button>
    </div>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-secondary/10 px-4 py-3 text-sm font-medium text-secondary" role="status">
            {{ session('success') }}</p>
    @endif

    <p class="mt-4 text-sm text-ink/70">
        Inactive services are hidden from the home page and the quote form. Their past requests are kept.
    </p>

    {{-- Ponsel: kartu --}}
    <ul class="mt-4 space-y-3 md:hidden">
        @forelse ($services as $service)
            <li class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-black/5">
                <div class="flex gap-3">
                    <x-fallback-img :src="$service->image_url" alt="" class="size-16 shrink-0 rounded-lg object-cover" />
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-primary">{{ $service->name }}</p>
                        <p class="mt-1 text-sm text-ink/70">{{ $service->description }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink/60">
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-0.5 font-semibold {{ $badge($service->is_active) }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span>
                            <span>{{ $service->quote_requests_count }}
                                {{ \Illuminate\Support\Str::plural('request', $service->quote_requests_count) }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.services.edit', $service) }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 text-sm font-semibold text-secondary ring-1 ring-secondary/40 hover:bg-secondary/5">Edit</a>
                    <x-admin.service-toggle :service="$service" />
                </div>
            </li>
        @empty
            <li class="rounded-2xl bg-white px-4 py-10 text-center text-ink/70 shadow-sm ring-1 ring-black/5">No
                services yet.</li>
        @endforelse
    </ul>

    {{-- Laptop: tabel --}}
    <div class="mt-4 hidden overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-black/5 md:block">
        <table class="w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="text-xs uppercase tracking-wide text-ink/60">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Service</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Requests</th>
                    <th scope="col" class="px-4 py-3 font-semibold"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($services as $service)
                    <tr class="hover:bg-neutral-cream/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-fallback-img :src="$service->image_url" alt=""
                                    class="size-14 shrink-0 rounded-lg object-cover" />
                                <div class="min-w-0">
                                    <p class="font-semibold text-primary">{{ $service->name }}</p>
                                    <p class="max-w-md text-ink/70">{{ $service->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badge($service->is_active) }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-ink/70">{{ $service->quote_requests_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.services.edit', $service) }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 text-sm font-semibold text-secondary ring-1 ring-secondary/40 hover:bg-secondary/5">Edit</a>
                                <x-admin.service-toggle :service="$service" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-ink/70">No services yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
