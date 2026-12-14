<x-layouts.admin :title="'Edit ' . $service->name">
    <a href="{{ route('admin.services.index') }}"
        class="inline-flex min-h-11 items-center gap-1 text-sm font-medium text-secondary hover:underline">
        <span aria-hidden="true">←</span> Back to services
    </a>
    <h1 class="text-3xl">Edit service</h1>

    <x-admin.service-form :action="route('admin.services.update', $service)" method="PUT" :service="$service" submit="Save changes" />
</x-layouts.admin>
