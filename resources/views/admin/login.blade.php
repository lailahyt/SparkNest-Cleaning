<x-layouts.app title="Admin login" noindex>
    <main class="flex min-h-screen items-center justify-center bg-neutral-cream px-4 py-12">
        <div class="w-full max-w-sm">
            <div class="mb-6 flex justify-center">
                <x-landing.logo />
            </div>

            <form method="POST" action="{{ route('admin.login.store') }}" novalidate
                class="rounded-2xl bg-white p-6 shadow-lg sm:p-8">
                @csrf

                <h1 class="text-2xl">Admin login</h1>

                <div class="mt-6">
                    <label for="email" class="block text-sm font-medium text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                        autocomplete="username" autofocus required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="mt-1 block w-full rounded-lg border bg-white px-3 py-2.5 text-base text-ink focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none {{ $errors->has('email') ? 'border-danger' : 'border-gray-300' }}">
                    <x-form-error name="email" />
                </div>

                <div class="mt-4">
                    <label for="password" class="block text-sm font-medium text-ink">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="mt-1 block w-full rounded-lg border bg-white px-3 py-2.5 text-base text-ink focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none {{ $errors->has('password') ? 'border-danger' : 'border-gray-300' }}">
                    <x-form-error name="password" />
                </div>

                <button type="submit"
                    class="mt-6 w-full rounded-lg bg-accent px-5 py-3 text-base font-semibold text-primary hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                    Log in
                </button>
            </form>
        </div>
    </main>
</x-layouts.app>
