<x-layouts.admin title="Add service">
    <a href="{{ route('admin.services.index') }}"
        class="inline-flex min-h-11 items-center gap-1 text-sm font-medium text-secondary hover:underline">
        <span aria-hidden="true">←</span> Back to services
    </a>
    <h1 class="text-3xl">Add service</h1>

    <x-admin.service-form :action="route('admin.services.store')" submit="Add service" />
</x-layouts.admin>
