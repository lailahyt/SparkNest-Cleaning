@props(['action', 'method' => 'POST', 'service' => null, 'submit' => 'Save'])
@php
    $label = 'block text-sm font-medium text-ink';
    $base =
        'mt-1 block w-full rounded-lg border bg-white px-3 py-2.5 text-base text-ink placeholder:text-gray-400 focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none';
    $field = fn(string $name) => $base . ' ' . ($errors->has($name) ? 'border-danger' : 'border-gray-300');
    $aria = fn(string $name) => $errors->has($name) ? 'aria-invalid=true aria-describedby=' . $name . '-error' : '';
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate
    class="mt-6 max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5 md:p-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <p class="mb-4 rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger" role="alert">
            Please fix the highlighted fields and try again.
        </p>
    @endif

    <div class="space-y-5">
        <div>
            <label for="name" class="{{ $label }}">Name <span class="text-danger"
                    aria-hidden="true">*</span></label>
            <input id="name" name="name" type="text" maxlength="100" required
                value="{{ old('name', $service?->name) }}" class="{{ $field('name') }}" {!! $aria('name') !!}>
            <x-form-error name="name" />
        </div>

        <div>
            <label for="description" class="{{ $label }}">Description <span class="text-danger"
                    aria-hidden="true">*</span></label>
            <textarea id="description" name="description" rows="3" maxlength="255" required
                class="{{ $field('description') }}" {!! $aria('description') !!}>{{ old('description', $service?->description) }}</textarea>
            <p class="mt-1 text-xs text-ink/60">Up to 255 characters. Shown on the service card on the home page.</p>
            <x-form-error name="description" />
        </div>

        <div>
            <label for="image" class="{{ $label }}">Image <span
                    class="font-normal text-ink/60">(optional)</span></label>

            @if ($service)
                <div class="mt-2 flex items-center gap-3">
                    <x-fallback-img :src="$service->image_url" :alt="'Current image of ' . $service->name"
                        class="aspect-[4/3] w-28 rounded-lg object-cover ring-1 ring-black/10" />
                    <p class="text-sm text-ink/70">Current image. Choose a file below to replace it.</p>
                </div>
            @endif

            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="{{ $field('image') }} min-h-11 file:mr-4 file:rounded-lg file:border-0 file:bg-neutral-cream file:px-4 file:py-2 file:font-medium file:text-secondary"
                {!! $aria('image') !!}>
            <p class="mt-1 text-xs text-ink/60">JPG, PNG or WebP, up to 2 MB. Without an image, a placeholder is shown.
            </p>
            <x-form-error name="image" />
        </div>

        <div>
            {{-- Hidden "0" memastikan nilai tetap terkirim saat kotak centang dikosongkan. --}}
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex min-h-11 cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $service?->is_active ?? true))
                    class="size-6 rounded border-gray-300 text-secondary focus:ring-secondary">
                <span class="text-base text-ink">Active (shown on the home page and in the quote form)</span>
            </label>
            <x-form-error name="is_active" />
        </div>
    </div>

    <div class="mt-8 flex flex-wrap items-center gap-3">
        <button type="submit"
            class="btn-motion inline-flex min-h-11 items-center rounded-lg bg-accent px-5 text-base font-semibold text-primary hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
            {{ $submit }}
        </button>
        <a href="{{ route('admin.services.index') }}"
            class="btn-motion inline-flex min-h-11 items-center rounded-lg px-2 text-base font-medium text-secondary hover:underline">Cancel</a>
    </div>
</form>
