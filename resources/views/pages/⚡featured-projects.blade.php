<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div id="projects" class="bg-surface-secondary py-20">
    <div class="page-container">

        {{-- Section heading --}}
        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <span class="metadata-label text-primary">
                    Selected Work
                </span>

                <h2 class="section-heading mt-2">
                    Featured Projects
                </h2>
            </div>

            <p class="lg:max-w-5/12 text-body-md text-blue-slate font-normal">
                A focused selection of native iOS applications,
                cross-platform exploration, and active product engineering.
            </p>
        </div>

        {{-- Featured project --}}
        <article class="mt-12 grid overflow-hidden rounded-md border border-border bg-surface-card lg:grid-cols-2">

            {{-- Project image --}}
            <div class="bg-surface-secondary p-6">
                <div class="image-container">
                    <img src="{{ asset('images/livio.png') }}" alt="Livio property management application"
                         class="aspect-video w-full object-cover">
                </div>
            </div>

            {{-- Project details --}}
            <div class="flex flex-col justify-between gap-10 p-8 lg:p-12">
                <div>
                    <span class="metadata-label text-primary">
                        Native iOS Development
                    </span>

                    <h3 class="mt-8 text-headline-md font-semibold">
                        Livio
                    </h3>

                    <p class="mt-6 text-body-md text-blue-slate font-normal">
                        A real estate property management application designed
                        to help landlords manage properties and occupants through
                        a modern mobile experience.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <span class="technology-badge">Swift</span>
                        <span class="technology-badge">SwiftUI</span>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-border pt-6">
                    <a href="{{ route('projects.show', 'livio') }}" class="font-medium text-primary hover:underline">
                        View Case Study →
                    </a>

                    <a href="https://github.com/Bewizi/Livio.git" target="blank"
                       class="text-blue-slate hover:text-primary">
                        GitHub ↗
                    </a>
                </div>
            </div>
        </article>

        {{-- Smaller project cards --}}
        <div class="mt-12 grid gap-8 lg:grid-cols-2">

            <article class="overflow-hidden rounded-md border border-border bg-surface-card">
                <div class="bg-surface-secondary p-6">
                    <div class="image-container">
                        <img src="{{ asset('images/closet.png') }}" alt="Closet fashion shopping application"
                             class="aspect-video w-full object-cover">
                    </div>
                </div>

                <div class="flex flex-col gap-8 p-8">
                    <div>
                        <span class="metadata-label text-primary">
                            Native iOS / E-commerce
                        </span>

                        <h3 class="mt-6 text-headline-md font-semibold">
                            Clot
                        </h3>

                        <p class="mt-6 text-body-md text-blue-slate font-normal">
                            A fashion e-commerce mobile application focused on
                            product discovery and an intuitive shopping experience.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <span class="technology-badge">Swift</span>
                            <span class="technology-badge">SwiftUI</span>
                        </div>
                    </div>

                    <div class="border-t border-border pt-6">
                        <a href="{{ route('projects.show', 'clot') }}" class="font-medium text-primary hover:underline">
                            View Case Study →
                        </a>
                    </div>
                </div>
            </article>

            <article class="overflow-hidden rounded-md border border-border bg-surface-card">
                <div class="bg-surface-secondary p-6">
                    <div class="image-container">
                        <img src="{{ asset('images/cinemax.png') }}" alt="Cinemax movie discovery application"
                             class="aspect-video w-full object-cover">
                    </div>
                </div>

                <div class="flex flex-col gap-8 p-8">
                    <div>
                        <span class="metadata-label">
                            Previous Mobile Development Project
                        </span>

                        <h3 class="mt-6 text-headline-md font-semibold">
                            Cinemax
                        </h3>

                        <p class="mt-6 text-body-md text-blue-slate font-normal">
                            A movie discovery application designed to help users
                            explore movies and entertainment content.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <span class="technology-badge">Flutter</span>
                        </div>
                    </div>

                    <div class="border-t border-border pt-6">
                        <a href="{{ route('projects.show', 'cinemax') }}"
                           class="font-medium text-primary hover:underline">
                            View Case Study →
                        </a>
                    </div>
                </div>
            </article>
        </div>

        <article class="mt-12 grid overflow-hidden rounded-md border border-border bg-surface-card lg:grid-cols-2">

            {{-- Project details --}}
            <div class="flex flex-col justify-between gap-10 p-8 lg:p-12">
                <div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="metadata-label text-label-sm font-medium">
                            COMMUNITY PLATFORM
                        </span>

                        <span class="technology-badge text-on-primary-tint bg-primary-tint text-label-sm font-medium">In
                            Development</span>
                    </div>

                    <h3 class="mt-8 text-headline-md font-semibold">
                        GrowthKonnect
                    </h3>

                    <p class="mt-6 text-body-md text-blue-slate font-normal">
                        A youth-focused community platform designed to
                        improve communication, engagement and
                        connections within a church community. Currently in
                        active architecture and early implementation.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <span class="technology-badge">Swift</span>
                        <span class="technology-badge">SwiftUI</span>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-border pt-6">
                    <a href="{{ route('projects.show', 'growthkonnect') }}"
                       class="font-medium text-primary hover:underline">
                        View Case Study →
                    </a>

                    <a href="#" class="text-blue-slate hover:text-primary">
                        Active Build — Preview
                    </a>
                </div>
            </div>

            {{-- Project image --}}
            <div class="bg-surface-secondary p-6">
                <div class="image-container">
                    <img src="{{ asset('images/GK HomeView.png') }}" alt="Livio property management application"
                         class="aspect-video w-full  object-cover">
                </div>
            </div>


        </article>
    </div>
</div>
