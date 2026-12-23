<footer class="bg-surface py-10 lg:py-12">
    <div class="page-container">
        <div class="flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between lg:gap-12">
            <div>
                <p class="text-headline-sm font-semibold text-on-surface">Toluwalase Samuel Bewaji</p>
                <p class="mt-2 text-body-lg text-blue-slate">Native iOS Developer</p>
            </div>

            <nav aria-label="Footer navigation" class="flex flex-wrap gap-x-8 gap-y-4 text-body-lg text-blue-slate">
                <a href="{{ route('home') }}" class="transition-colors hover:text-primary">Home</a>
                <a href="{{ route('home') }}#about" class="transition-colors hover:text-primary">About</a>
                <a href="{{ route('home') }}#projects" class="transition-colors hover:text-primary">Projects</a>
                <a href="{{ route('home') }}#expertise" class="transition-colors hover:text-primary">Expertise</a>
                <a href="{{ route('home') }}#contact" class="transition-colors hover:text-primary">Contact</a>
            </nav>

            <nav aria-label="Social links" class="flex gap-8 text-body-lg text-blue-slate">
                <a href="https://github.com/Bewizi" target="blank"
                    class="transition-colors hover:text-primary">GitHub</a>
                <a href="https://www.linkedin.com/in/toluwalase-bewaji-ba73ab198/" target="blank"
                    class="transition-colors hover:text-primary">LinkedIn</a>
                <a href="https://x.com/__onlychild" target="blank" class="transition-colors hover:text-primary">X</a>
            </nav>
        </div>

        <div class="mt-10 border-t border-border pt-8 lg:mt-12 lg:flex lg:items-center lg:justify-between">
            <p class="text-body-lg text-blue-slate">© {{ date('Y') }} Toluwalase Samuel Bewaji. All rights reserved.
            </p>
            <p class="mt-4 font-medium text-on-surface lg:mt-0">Designed with intention. Built with purpose.</p>
        </div>
    </div>
</footer>
