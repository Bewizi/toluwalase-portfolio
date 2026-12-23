<?php

use Livewire\Component;

new class extends Component {
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $message = '';
};
?>

<section id="contact" class="bg-surface-secondary py-20 lg:py-24">
    <div class="page-container grid gap-12 lg:grid-cols-2 lg:items-start lg:gap-16">
        <div class="flex flex-col gap-12">
            <div>
                <span class="metadata-label text-primary">GET IN TOUCH</span>
                <h2 class="mt-5 text-headline-md lg:text-headline-lg font-semibold leading-[1.1] tracking-[-1.5px]">
                    Have a project in mind? Let’s build something meaningful.
                </h2>
                <p class="mt-6  text-body-md font-normal text-blue-slate">
                    I'm always interested in connecting with people building useful products and exploring exciting
                    opportunities.
                </p>
            </div>

            <div class="rounded-lg border border-border bg-surface-card p-6 lg:p-12">
                <p class="font-mono text-mono-sm uppercase text-text-muted">Direct channels (editable)</p>

                <div class="mt-8 flex flex-col">
                    <div class="flex items-center justify-between gap-6 border-b border-border py-3">
                        <span>Email</span>
                        <span class="font-mono text-mono-sm text-text-muted">[ your-email@domain.com ]</span>
                    </div>
                    <div class="flex items-center justify-between gap-6 border-b border-border py-3">
                        <span>LinkedIn</span>
                        <span class="font-mono text-mono-sm text-text-muted">[ linkedin.com/in/username ]</span>
                    </div>
                    <div class="flex items-center justify-between gap-6 border-b border-border py-3">
                        <span>GitHub</span>
                        <span class="font-mono text-mono-sm text-text-muted">[ github.com/username ]</span>
                    </div>
                    <div class="flex items-center justify-between gap-6 py-3">
                        <span>X (Twitter)</span>
                        <span class="font-mono text-mono-sm text-text-muted">[ x.com/username ]</span>
                    </div>
                </div>
            </div>
        </div>

        <form class="rounded-lg border border-border bg-surface-card p-6 lg:p-12" wire:submit.prevent>
            <div class="grid gap-6 md:grid-cols-2">
                <label class="grid gap-2 text-title-md font-medium">
                    Full Name
                    <input wire:model="name" type="text" placeholder="Your full name"
                        class="form-input h-[88px] text-body-lg">
                </label>

                <label class="grid gap-2 text-title-md font-medium">
                    Email Address
                    <input wire:model="email" type="email" placeholder="you@domain.com"
                        class="form-input h-[88px] text-body-lg">
                </label>
            </div>

            <label class="mt-6 grid gap-2 text-title-md font-medium">
                Subject
                <input wire:model="subject" type="text" placeholder="iOS role, product collaboration, or inquiry"
                    class="form-input h-[88px] text-body-lg">
            </label>

            <label class="mt-6 grid gap-2 text-title-md font-medium">
                Message
                <textarea wire:model="message" rows="5" placeholder="Tell me about your project, timeline, or opportunity..."
                    class="form-input resize-none text-body-lg"></textarea>
            </label>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-6">
                <button type="submit" class="button-primary rounded-lg px-8 py-4 text-body-lg">
                    Send Message <span class="ml-3 text-2xl leading-none">➤</span>
                </button>
                <span class="font-mono text-mono-sm text-text-muted underline underline-offset-4">Preview failed
                    state</span>
            </div>
        </form>
    </div>
</section>
