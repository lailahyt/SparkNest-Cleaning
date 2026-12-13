<footer class="bg-primary text-white">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
        <div class="flex flex-col gap-8 md:flex-row md:items-start md:justify-between">
            <div>
                <x-landing.logo light />
                <p class="mt-3 max-w-xs text-sm text-white/70">Friendly, careful home cleaning with clear quotes.</p>
            </div>
            <nav aria-label="Footer" class="flex flex-wrap gap-x-6 gap-y-2">
                <a href="#services" class="text-white/80 hover:text-accent">Services</a>
                <a href="#why-us" class="text-white/80 hover:text-accent">Why Us</a>
                <a href="#reviews" class="text-white/80 hover:text-accent">Reviews</a>
                <a href="#quote" class="text-white/80 hover:text-accent">Get a Quote</a>
            </nav>
        </div>

        <div class="mt-10 border-t border-white/15 pt-6 text-sm">
            <p class="font-semibold text-accent">Concept project</p>
            <p class="mt-1 text-white/70">All names, reviews and images are fictional. © {{ date('Y') }} SparkNest
                Cleaning</p>
        </div>
    </div>
</footer>
