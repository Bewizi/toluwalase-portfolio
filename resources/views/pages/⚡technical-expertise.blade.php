<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div id="expertise" class="page-container py-20">
    {{-- Section heading --}}
    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <span class="metadata-label text-primary">
                CAPABILITIES
            </span>

            <h2 class="section-heading mt-2">
                Technical Expertise
            </h2>
        </div>
    </div>
    <div class="mt-12 grid overflow-hidden  lg:grid-cols-2 gap-6">
        <div class="project-card">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between mt-12 mb-4">
                <h4 class="text-headline-md font-semibold">iOS Development</h4>
                <span class="metadata-label text-primary">01</span>
            </div>

            <div class="w-full h-0.5 bg-blue-slate"></div>

            <div class="mt-8 flex flex-wrap gap-3">
                <span class="technology-badge">Swift</span>
                <span class="technology-badge">SwiftUI</span>
                <span class="technology-badge">UIKit</span>
                <span class="technology-badge">Xcode</span>
                <span class="technology-badge">MVVM</span>
                <span class="technology-badge">iOS SDK</span>
            </div>

        </div>


        <div class="project-card">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between mt-12 mb-4">
                <h4 class="text-headline-md font-semibold">Backend Development</h4>
                <span class="metadata-label text-primary">02</span>
            </div>

            <div class="w-full h-0.5 bg-blue-slate"></div>

            <div class="mt-8 flex flex-wrap gap-3">
                <span class="technology-badge">Laravel</span>
                <span class="technology-badge">PHP</span>
                <span class="technology-badge">REST APIs</span>
                <span class="technology-badge">Authentication</span>
                <span class="technology-badge">PostgreSQL</span>
            </div>
        </div>


        <div class="project-card">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between mt-12 mb-4">
                <h4 class="text-headline-md font-semibold">Development Tools</h4>
                <span class="metadata-label text-primary">03</span>
            </div>

            <div class="w-full h-0.5 bg-blue-slate"></div>

            <div class="mt-8 flex flex-wrap gap-3">
                <span class="technology-badge">Git</span>
                <span class="technology-badge">GitHub</span>
                <span class="technology-badge">Postman</span>
                <span class="technology-badge">Figma</span>
            </div>
        </div>

        <div class="project-card">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between mt-12 mb-4">
                <h4 class="text-headline-md font-semibold">Engineering Practices</h4>
                <span class="metadata-label text-primary">04</span>
            </div>

            <div class="w-full h-0.5 bg-blue-slate"></div>

            <div class="mt-8 flex flex-wrap gap-3">
                <span class="technology-badge">Reusable Components</span>
                <span class="technology-badge">API Integration</span>
                <span class="technology-badge">UI Architecture</span>
                <span class="technology-badge">Responsive Design</span>
                <span class="technology-badge">Debugging & Testing</span>
            </div>
        </div>
    </div>
</div>
