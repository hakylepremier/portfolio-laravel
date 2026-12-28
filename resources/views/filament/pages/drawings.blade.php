<x-filament-panels::page>
    @foreach ($drawings as $name => $drawing)
        <x-filament::section :heading="$drawing['label']" :description="$drawing['usedIn'] ? 'Used in '.$drawing['usedIn'] : 'Not used yet'" wire:key="{{ $name }}">
            <x-slot:afterHeader>
                <x-filament::tabs label="Background">
                    @foreach (\App\Enums\Theme::cases() as $theme)
                        <x-filament::tabs.item :active="$themes[$name] === $theme->value" wire:click="show('{{ $name }}', '{{ $theme->value }}')">
                            {{ $theme->getLabel() }}
                        </x-filament::tabs.item>
                    @endforeach
                </x-filament::tabs>
            </x-slot:afterHeader>

            @include('filament.drawing-preview', ['name' => $name, 'theme' => $themes[$name]])
        </x-filament::section>
    @endforeach
</x-filament-panels::page>
