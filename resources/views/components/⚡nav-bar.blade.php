<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <header
        x-data="{ open: false}"
        class="flex items-center justify-between max-w-7xl mx-auto py-4 px-6">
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
        <nav x-data="{ active: window.location.hash.slice(1) || 'home' }"
             class="hidden lg:flex justify-center items-center gap-8">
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

        <button
            type="button"
            class="lg:hidden"
            @click="open = !open"
        >
            <x-ionicon-menu x-show="!open" class="w-6 h-6"/>
            <x-ionicon-close x-show="open" class="w-6 h-6"/>
        </button>

        <nav
            x-show="open"
            x-transition
            @click.outside="open = false"
            class="absolute  w-full left-0 right-0  top-14 bg-white border-t lg:hidden"
        >
            <ul class="flex flex-col gap-5 p-6">
                <li>
                    <a href="/" @click="open = false">Home</a>
                </li>

                <li>
                    <a href="#about" @click="open = false">About</a>
                </li>

                <li>
                    <a href="#projects" @click="open = false">Projects</a>
                </li>

                <li>
                    <a href="#contact" @click="open = false">Contact</a>
                </li>

                <l>
                    <a href="#contact" class="button-primary font-medium font-sans text-label-lg w-full">
                        Let's Talk
                    </a>
                </l>
            </ul>


        </nav>

    </header>
</div>
