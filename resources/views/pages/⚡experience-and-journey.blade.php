<?php

use Livewire\Component;

new class extends Component {
    /**
     * @var array<int, array{date: string, title: string, description: string}>
     */
    public array $timeline = [
        [
            'date' => '[ Date Range — Editable ]',
            'title' => '[ Role / Professional Experience — Editable Placeholder ]',
            'description' => 'Add verified organisation name, responsibilities, iOS or Laravel deliverables, and technical contributions here.',
        ],
        [
            'date' => '[ Milestone Date — Editable ]',
            'title' => 'Independent iOS & Backend Projects',
            'description' => 'Designing and engineering native SwiftUI applications (Livio, Clot) and full-stack community initiatives (GrowthKonnect).',
        ],
        [
            'date' => '[ Date Range — Editable ]',
            'title' => '[ Volunteering / Learning Milestone — Editable Placeholder ]',
            'description' => 'Space for community involvement, technical mentoring, or formal education milestones.',
        ],
    ];
};
?>

<section id="experience" class="lg:py-24">
    <div class="page-container">
        <div class="max-w-4xl">
            <span class="metadata-label text-primary">TIMELINE</span>
            <h2 class="mt-4 text-headline-lg font-semibold tracking-tight lg:text-headline-lg lg:leading-[1.1]">
                Experience &amp; Journey
            </h2>
            <p class="mt-5 max-w-3xl text-body-md font-normal text-blue-slate">
                Structured space for professional roles, independent iOS projects, volunteering, and engineering
                milestones.
            </p>
        </div>

        <div class="mt-16 border-t border-white/80">
            @foreach ($timeline as $item)
                <article
                    class="grid gap-6 border-b border-white/80 py-10 lg:grid-cols-[minmax(260px,1fr)_minmax(0,3fr)] lg:gap-12 lg:py-14">
                    <p class="font-mono text-mono-sm leading-6 text-blue-slate">
                        {{ $item['date'] }}
                    </p>

                    <div class="max-w-4xl">
                        <h3 class="text-body-lg font-semibold leading-7 text-on-surface">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-4 lg:max-w-3xl text-body-sm text-blue-slate">
                            {{ $item['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
