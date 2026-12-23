<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="">
    <div class="flex flex-col lg:flex-row justify-between items-center gap-6 py-12 max-w-7xl mx-auto px-6">

        {{-- hero section --}}
        <div>
            <div class="button-secondary flex gap-2 items-center w-fit mb-6">
                {{-- circle --}}
                <div class="w-2 h-2 bg-primary rounded-full"></div>
                {{-- text --}}
                <p class="text-label-sm font-medium font-sans text-on-surface">Availability: [ Configurable Status — e.g.
                    Open to iOS Roles ]</p>
            </div>

            <span class="text-primary font-mono font-medium text-label-sm pb-2">HELLO, I'M</span>
            <h1 class="text-headline-md lg:text-display-lg font-sans font-bold text-on-surface pb-7">Building thoughtful
                digital experiences
                for Apple platforms.</h1>
            <div class="flex flex-col gap-1 pb-6">
                <h6 class="font-sans font-semibold text-body-lg text-on-surface">Toluwalase Samuel Bewaji</h6>
                <p class="font-mono font-medium text-label-sm text-blue-slate">Native iOS Developer | Swift & SwiftUI  ·
                    Laravel Backend Development</p>
            </div>
            <p class="text-body-md font-sans font-normal text-blue-slate pb-6">I'm a Native iOS Developer passionate
                about
                building intuitive, reliable and
                beautifully crafted mobile applications using Swift and SwiftUI. I also work
                with Laravel to build backend systems and APIs that power digital products.</p>

            <div class="flex flex-col lg:flex-row items-center gap-4">
                <a href="#projects" class="button-primary font-medium font-sans text-label-lg w-full lg:w-fit">
                    Explore My Work
                    <span>
                        <x-bi-arrow-right-short class="w-6 h-6" />
                    </span>
                </a>
                <a href="#contact" class="button-secondary font-medium font-sans text-label-lg w-full lg:w-fit">
                    Get In Touch
                </a>
            </div>
        </div>

        <div class="project-card">
            <div>
                <img class="rounded-md" src="{{ asset('images/profile-pic.png') }}" alt="Profile Picture"
                    class="project-card__image-img" />
            </div>
            <div class="flex justify-between items-center pt-4">
                <span
                    class="font-medium font-mono text-label-sm text-on-surface bg-surface-secondary px-2 py-1 rounded-md">Swift</span>
                <span
                    class="font-medium font-mono text-label-sm text-on-primary-tint bg-primary-tint px-2 py-1 rounded-md">SwiftUI</span>
                <span
                    class="font-medium font-mono text-label-sm text-on-surface bg-surface-secondary px-2 py-1 rounded-md">Xcode</span>
            </div>
        </div>
    </div>

    <livewire:technology-strip />
    <livewire:pages::about />
    <livewire:pages::featured-projects />
    <livewire:pages::technical-expertise />
    <livewire:pages::development-philosophy />
    <livewire:pages::experience-and-journey />
    <livewire:pages::contact-section />
</div>
