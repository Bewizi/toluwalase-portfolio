<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div id="expertise" class="bg-surface-secondary py-20">
    <div class="page-container">
        <div>
            <span class="metadata-label text-primary">
                PROCESS
            </span>

            <h2 class="section-heading mt-2">
                How I approach building software.
            </h2>
        </div>
    </div>

    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between mt-12 page-container">
        <div class="project-card">
            <span class="metadata-label text-primary mb-4 inline-block">01 — UNDERSTAND</span>
            <h6 class="text-body-lg text-on-surface font-semibold mb-4">Understand</h6>
            <p class="text-body-sm font-normal text-blue-slate">Understand the problem,
                requirements and intended
                users before writing code.</p>
        </div>
        <div class="project-card">
            <span class="metadata-label text-primary mb-4 inline-block">02 — DESIGN</span>
            <h6 class="text-body-lg text-on-surface font-semibold mb-4">Design</h6>
            <p class="text-body-sm font-normal text-blue-slate">Plan the user experience,
                interface and application
                structure with clarity..</p>
        </div>
        <div class="project-card">
            <span class="metadata-label text-primary mb-4 inline-block">03 — BUILD</span>
            <h6 class="text-body-lg text-on-surface font-semibold mb-4">Build</h6>
            <p class="text-body-sm font-normal text-blue-slate">Develop reusable components,
                implement architecture and
                integrate backend services.</p>
        </div>
        <div class="project-card">
            <span class="metadata-label text-primary mb-4 inline-block">004 — REFINE</span>
            <h6 class="text-body-lg text-on-surface font-semibold mb-4">Refine</h6>
            <p class="text-body-sm font-normal text-blue-slate">Test, debug, optimise and
                improve the product across
                real-world scenarios.</p>
        </div>
    </div>
</div>
