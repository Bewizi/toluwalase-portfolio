<?php

use Livewire\Component;

new class extends Component {
    public string $project = '';

    public array $selectedProject = [];

    public array $projects = [
        'livio' => [
            'title' => 'Livio — Property & Occupant Management',
            'category' => 'Native iOS Development',
            'description' => 'A real estate property management application designed to help landlords manage properties and occupants through a modern, native iOS experience.',
            'image' => 'images/livio.png',
            'role' => 'iOS Developer',
            'stack' => 'Swift & SwiftUI',
            'architecture' => 'MVVM',
            'technologies' => ['Swift', 'SwiftUI', 'Xcode', 'MVVM', 'REST APIs'],
            'overview' => 'Livio streamlines day-to-day property oversight for landlords by consolidating unit status, occupant records, and property details into a fast, native iOS interface.',
            'problem' => 'Landlords managing multiple units often rely on fragmented spreadsheets and messaging threads, making it difficult to check occupancy status and tenant records on the go.',
            'objectives' => 'Deliver an intuitive, single-handed mobile workflow for inspecting property portfolios, tracking occupant details, and maintaining clear visual hierarchy across screens.',
            'features' => ['Portfolio Overview', 'Occupant Directory', 'Property Detail Views'],
            'github' => 'https://github.com/Bewizi/Livio.git',
        ],
        'clot' => [
            'title' => 'Clot — Fashion E-commerce',
            'category' => 'Native iOS / E-commerce',
            'description' => 'A fashion e-commerce mobile application focused on product discovery and an intuitive shopping experience.',
            'image' => 'images/closet.png',
            'role' => 'iOS Developer',
            'stack' => 'Swift & SwiftUI',
            'architecture' => 'MVVM',
            'technologies' => ['Swift', 'SwiftUI', 'Xcode', 'MVVM'],
            'overview' => 'Clot brings product discovery, browsing, and shopping into a focused mobile experience for fashion customers.',
            'problem' => 'Fashion shoppers need a fast way to browse products, compare details, and move from discovery to purchase without unnecessary friction.',
            'objectives' => 'Create a polished shopping flow with clear product hierarchy, responsive filtering, and reusable SwiftUI components.',
            'features' => ['Product Discovery', 'Shopping Flow', 'Order Summary'],
            'github' => 'https://github.com/Bewizi/Clot-IOS.git',
        ],
        'cinemax' => [
            'title' => 'Cinemax — Movie Discovery',
            'category' => 'Mobile Development',
            'description' => 'A movie discovery application designed to help users explore movies and entertainment content.',
            'image' => 'images/cinemax.png',
            'role' => 'Mobile Developer',
            'stack' => 'Flutter',
            'architecture' => 'Feature-based',
            'technologies' => ['Flutter', 'Dart', 'REST APIs'],
            'overview' => 'Cinemax gives users a simple way to discover films, review details, and find their next watch.',
            'problem' => 'Movie discovery can become overwhelming when users have to move between multiple services to find useful information.',
            'objectives' => 'Make browsing enjoyable through a clear content hierarchy, responsive layouts, and fast access to movie details.',
            'features' => ['Movie Discovery', 'Film Details', 'Search & Browse'],
            'github' => 'https://github.com/Bewizi/cinemax.git',
        ],
        'growthkonnect' => [
            'title' => 'GrowthKonnect — Community Platform',
            'category' => 'Community Platform',
            'description' => 'A youth-focused community platform designed to improve communication, engagement, and connections within a church community.',
            'image' => 'images/GK HomeView.png',
            'role' => 'iOS Developer',
            'stack' => 'Swift & SwiftUI',
            'architecture' => 'MVVM',
            'technologies' => ['Swift', 'SwiftUI', 'MVVM', 'REST APIs'],
            'overview' => 'GrowthKonnect is an active product build focused on helping a church community communicate and stay engaged.',
            'problem' => 'Community information is often scattered across channels, making it difficult for members to stay connected to events and conversations.',
            'objectives' => 'Create a dependable foundation for community updates, engagement, and future feature growth.',
            'features' => ['Community Feed', 'Events & Updates', 'Member Connections'],
            'github' => 'https://github.com/Bewizi/KOINO.git',
        ],
    ];

    public function mount(): void
    {
        abort_unless(array_key_exists($this->project, $this->projects), 404);

        $this->selectedProject = $this->projects[$this->project];
    }
};
?>

<div>
    <main class="bg-surface">
        <section class="page-container py-20">
            <a href="{{ route('home') }}#projects" class="text-body-md text-blue-slate hover:text-primary">
                ← Back to Projects
            </a>

            <div class="mt-16 flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-4xl">
                    <span class="metadata-label text-primary">Case Study · {{ $selectedProject['category'] }}</span>
                    <h1 class="mt-8 text-headline-md lg:text-display-lg font-semibold">{{ $selectedProject['title'] }}
                    </h1>
                    <p class="mt-6 text-body-md lg:text-body-lg text-blue-slate">{{ $selectedProject['description'] }}
                    </p>
                </div>

                <a href="{{ $selectedProject['github'] }}" target="blank" class="button-secondary shrink-0">GitHub
                    Repository ↗</a>
            </div>
        </section>

        <section class="page-container border-t border-border py-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['Category' => $selectedProject['category'], 'Role' => $selectedProject['role'], 'Primary Stack' => $selectedProject['stack'], 'Architecture' => $selectedProject['architecture']] as $label => $value)
                    <div>
                        <span class="metadata-label">{{ $label }}</span>
                        <p class="mt-2 text-title-md">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="page-container pb-20">
            <div class="image-container flex aspect-16/8 items-center justify-center bg-surface-secondary p-8">
                @if (file_exists(public_path($selectedProject['image'])))
                    <img src="{{ asset($selectedProject['image']) }}" alt="{{ $selectedProject['title'] }}"
                         class="max-h-full w-full object-contain">
                @else
                    <span class="metadata-label text-text-muted">Project image coming soon</span>
                @endif
            </div>
        </section>

        <section class="border-t border-border py-20">
            <div class="page-container grid gap-12 lg:grid-cols-3">
                <div>
                    <span class="metadata-label text-primary">01 · Context</span>
                    <h2 class="mt-4 text-headline-md lg:text-headline-lg font-semibold">Overview &amp; Problem Statement
                    </h2>
                </div>
                <div class="lg:col-span-2">
                    <h3 class="text-headline-sm font-semibold">Project Overview</h3>
                    <p class="mt-4 text-body-md lg:text-body-lg text-blue-slate">{{ $selectedProject['overview'] }}</p>
                    <div class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach (['Problem Statement' => $selectedProject['problem'], 'Project Objectives' => $selectedProject['objectives']] as $heading => $text)
                            <article class="rounded-md border border-border bg-surface-card p-8">
                                <h3 class="text-headline-sm font-semibold">{{ $heading }}</h3>
                                <p class="mt-4 text-body-lg text-blue-slate">{{ $text }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-surface-secondary py-20">
            <div class="page-container grid gap-12 lg:grid-cols-3">
                <div>
                    <span class="metadata-label text-primary">02 · Product &amp; Stack</span>
                    <h2 class="mt-4 text-headline-md lg:text-headline-lg font-semibold">Design Approach &amp; Key
                        Features</h2>
                </div>
                <div class="lg:col-span-2">
                    <h3 class="text-headline-sm font-semibold">Technology Stack</h3>
                    <div class="mt-5 flex flex-wrap gap-3">
                        @foreach ($selectedProject['technologies'] as $technology)
                            <span class="technology-badge">{{ $technology }}</span>
                        @endforeach
                    </div>
                    <div class="mt-10 grid gap-6 md:grid-cols-3">
                        @foreach ($selectedProject['features'] as $index => $feature)
                            <article class="rounded-md border border-border bg-surface-card p-8">
                                <span class="metadata-label text-primary">Feature
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-4 text-headline-sm font-semibold">{{ $feature }}</h3>
                                <p class="mt-3 text-body-md text-blue-slate">A focused workflow designed around the
                                    needs of
                                    this product.</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="page-container py-20">
            <div class="grid gap-12 lg:grid-cols-3">
                <div>
                    <span class="metadata-label text-primary">03 · Engineering</span>
                    <h2 class="mt-4 text-headline-md lg:text-headline-lg font-semibold">Architecture &amp;
                        Implementation</h2>
                </div>
                <div class="lg:col-span-2">
                    <article class="rounded-md border border-border bg-surface-card p-8 lg:p-12">
                        <h3 class="text-headline-sm font-semibold">{{ $selectedProject['architecture'] }} &amp;
                            Component
                            Composition</h3>
                        <p class="mt-4 text-body-lg text-blue-slate">Views remain declarative and lightweight by
                            delegating
                            state transformations and asynchronous work to focused view models. Reusable components keep
                            spacing, typography, and interaction patterns consistent across the product.</p>
                    </article>
                    <div class="mt-8 rounded-md border border-border bg-surface-secondary p-8 lg:p-12">
                        <h3 class="text-headline-sm font-semibold">Lessons Learned</h3>
                        <p class="mt-4 text-body-lg text-blue-slate">Designing modular components early reduces UI
                            regression, while clear separation between networking and view state makes future changes
                            easier
                            to test and maintain.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
