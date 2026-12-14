@props(['service'])
<form method="POST" action="{{ route('admin.services.toggle', $service) }}">
    @csrf
    @method('PATCH')
    <button type="submit" @class([
        'inline-flex min-h-11 items-center justify-center rounded-lg px-4 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary',
        'border border-secondary text-secondary hover:bg-secondary/5' =>
            $service->is_active,
        'bg-accent text-primary hover:brightness-95' => !$service->is_active,
    ])>
        {{ $service->is_active ? 'Deactivate' : 'Activate' }}
    </button>
</form>
