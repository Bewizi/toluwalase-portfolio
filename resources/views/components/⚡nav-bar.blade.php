<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <header class="flex items-center justify-between max-w-7xl mx-auto py-4 px-6">
        {{--    name --}}
        <a href="" class="flex justify-center items-center gap-2">
            <span
                class="bg-on-surface-card text-on-primary font-mono font-medium text-label-sm w-8 h-8 rounded-md flex items-center justify-center">
                TB
            </span>
            <span class="text-title-md font-sans font-semibold text-on-surface
        ">TOLUWALASE.</span>
        </a>
        {{--    links --}}
        <nav class="hidden lg:flex justify-center items-center gap-8">
            <ul class="flex justify-center items-center gap-8 font-medium font-sans text-label-md text-blue-slate">
                <li><a href="" wire:navigate class="data-current:font-medium date-current:text-on-surface">Home</a>
                </li>
                <li><a href="" wire:navigate
                        class="data-current:font-medium date-current:text-on-surface">About</a></li>
                <li><a href="" wire:navigate
                        class="data-current:font-medium date-current:text-on-surface">Projects</a></li>
                <li><a href="" wire:navigate
                        class="data-current:font-medium date-current:text-on-surface">Expertise</a></li>
                <li><a href="" wire:navigate
                        class="data-current:font-medium date-current:text-on-surface">Contact</a></li>
            </ul>
        </nav>
        {{--    button --}}

        <a href="" class="button-primary font-medium font-sans text-label-lg hidden lg:flex">
            Let's Talk
        </a>

    </header>
</div>
