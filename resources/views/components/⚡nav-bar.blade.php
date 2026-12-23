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
        <nav x-data="{ active: window.location.hash.slice(1) || 'home' }" class="hidden lg:flex justify-center items-center gap-8">
            <ul class="flex justify-center items-center gap-8 font-medium font-sans text-label-md text-blue-slate">
                <li><a href="/" @click="active = 'home'"
                        :class="active === 'home' ? 'text-on-surface font-medium' : ''">Home</a>
                </li>
                <li><a href="#about" @click="active = 'about'"
                        :class="active === 'about' ? 'text-on-surface font-medium' : ''">About</a>
                </li>
                <li><a href="#projects" @click="active = 'projects'"
                        :class="active === 'projects' ? 'text-on-surface font-medium' : ''">Projects</a></li>
                <li><a href="#expertise" @click="active = 'expertise'"
                        :class="active === 'expertise' ? 'text-on-surface font-medium' : ''">Expertise</a>
                </li>
                <li><a href="#contact" @click="active = 'contact'"
                        :class="active === 'contact' ? 'text-on-surface font-medium' : ''">Contact</a></li>
            </ul>
        </nav>
        {{--    button --}}

        <a href="#contact" class="button-primary font-medium font-sans text-label-lg hidden lg:flex">
            Let's Talk
        </a>

    </header>
</div>
