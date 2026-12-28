{{-- The saved project inside the admin panel. It loads again each time the tab is opened. --}}
<div x-data="{
        page: 'project',
        phone: false,
        src: '',
        scale: 1,
        load() {
            const url = new URL(this.$root.dataset[this.page], location.origin);
            url.searchParams.set('preview', Date.now());
            this.src = url.href;
            this.fit();
        },
        fit() { this.scale = this.phone ? 1 : Math.min(1, this.$refs.frame.clientWidth / 1440); },
    }"
    x-intersect:enter="load()" x-on:resize.window="fit()"
    data-project="{{ route('projects.show', $record, absolute: false) }}"
    data-homepage="{{ route('preview.homepage', $record, absolute: false) }}">
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px 24px; margin-bottom: 16px">
        <x-filament::tabs label="Page">
            <x-filament::tabs.item alpine-active="page === 'project'" x-on:click="page = 'project'; load()">Project page</x-filament::tabs.item>
            <x-filament::tabs.item alpine-active="page === 'homepage'" x-on:click="page = 'homepage'; load()">Homepage section</x-filament::tabs.item>
        </x-filament::tabs>
        <x-filament::tabs label="Screen">
            <x-filament::tabs.item alpine-active="! phone" x-on:click="phone = false; fit()">Desktop</x-filament::tabs.item>
            <x-filament::tabs.item alpine-active="phone" x-on:click="phone = true; fit()">Phone</x-filament::tabs.item>
        </x-filament::tabs>
        <span style="font-size: 14px; opacity: .7">This is the last saved version.</span>
    </div>

    <div wire:ignore x-ref="frame" style="height: 75vh; overflow: hidden; border-radius: 12px; background: #e1e7ed">
        <iframe title="Preview" x-bind:src="src || null"
            x-bind:style="{ width: phone ? '390px' : '1440px', height: `${75 / scale}vh`, transform: `scale(${scale})`, marginInline: phone ? 'auto' : '0' }"
            style="display: block; max-width: none; border: 0; transform-origin: top left"></iframe>
    </div>
</div>
