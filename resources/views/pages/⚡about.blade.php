<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div id="about" class="max-w-7xl mx-auto px-6 py-12 flex flex-col lg:flex-row justify-between items-center gap-6">
    <div>
        <span class="text-primary font-mono font-medium text-label-sm pb-1">ABOUT</span>
        <h2 class="text-headline-lg font-semibold text-on-surface">A little about me.</h2>

        <p class="text-body-lg  font-normal text-blue-slate py-6 ">I am Toluwalase Samuel Bewaji, a Native iOS
            Developer focused on crafting clear,
            responsive, and dependable applications for Apple platforms with Swift and SwiftUI.
            Alongside mobile engineering, I build structured backend APIs and data models with
            Laravel and PostgreSQL.</p>
        <p class="text-body-lg  font-normal text-blue-slate py-6 ">
            <strong class="text-on-surface">Journey & Motivation:</strong> [ Editable placeholder —
            Share how your interest in software
            development started, what drew you to native iOS engineering, and the problems
            you enjoy solving most. ]
        </p>
        <p class="text-body-lg font-normal text-blue-slate py-6 ">
            <strong class="text-on-surface">Engineering Philosophy:</strong> I value clean
            architecture, reusable UI components, and
            thoughtful attention to detail—ensuring that every interaction feels intentional and
            every codebase remains maintainable as a product grows.
        </p>
    </div>

    <div class="project-card w-full">
        <span class="text-primary font-mono font-medium text-label-sm pb-1">CURRENT FOCUS</span>
        <h4 class="text-headline-lg font-semibold text-on-surface pb-4">Currently focused on</h4>

        <div class="w-full h-0.5 bg-blue-slate"></div>

        <ul class="flex flex-col gap-6 py-6">

            <li class="flex items-start gap-4">
                <x-bi-check-circle class=" h-5 w-5 shrink-0 text-primary" />

                <div>
                    <h5 class="text-label-lg font-medium text-on-surface">
                        Native iOS Development
                    </h5>

                    <p class="text-body-sm text-blue-slate">
                        Building responsive, HIG-aligned experiences for iPhone.
                    </p>
                </div>
            </li>

            <li class="flex items-start gap-4">
                <x-bi-check-circle class=" h-5 w-5 shrink-0 text-primary" />

                <div>
                    <h5 class="text-label-lg font-medium text-on-surface">
                        SwiftUI
                    </h5>

                    <p class="text-body-sm text-blue-slate">
                        Declarative interfaces, state management, and fluid
                        motion.
                    </p>
                </div>
            </li>

            <li class="flex items-start gap-4">
                <x-bi-check-circle class=" h-5 w-5 shrink-0 text-primary" />

                <div>
                    <h5 class="text-label-lg font-medium text-on-surface">
                        Software Architecture
                    </h5>

                    <p class="text-body-sm text-blue-slate">
                        Modular MVVM structures and testable domain
                        layers.
                    </p>
                </div>
            </li>

            <li class="flex items-start gap-4">
                <x-bi-check-circle class=" h-5 w-5 shrink-0 text-primary" />

                <div>
                    <h5 class="text-label-lg font-medium text-on-surface">
                        Backend Integration
                    </h5>

                    <p class="text-body-sm text-blue-slate">
                        Connecting iOS clients cleanly to Laravel REST APIs.
                    </p>
                </div>
            </li>
        </ul>
    </div>
</div>
