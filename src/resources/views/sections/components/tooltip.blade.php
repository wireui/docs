<div>
    <x-slot name="summary">
        <x-docs::summary>
            <x-docs::summary.header href="#tooltip-simple" label="Tooltip Simple" />

            <x-docs::summary.header href="#tooltip-positions" label="Tooltip Positions" />

            <x-docs::summary.header href="#tooltip-delay" label="Tooltip Delay" />

            <x-docs::summary.header href="#tooltip-api" label="Tooltip API" />
        </x-docs::summary>
    </x-slot>

    <x-docs::title id="tooltip" title="Tooltip" />

    <x-docs::text>
        A tooltip shows a short help text when the pointer or the keyboard focus is on an element. It closes with the Escape key, moves to the other side when there is no space, and is read by screen readers.
    </x-docs::text>

    <x-docs::subtitle id="tooltip-simple" title="Tooltip Simple" />

    <x-docs::text>
        Wrap any element with the tooltip.
    </x-docs::text>

    <x-docs::code.preview language="blade">
        <x-slot name="slot" class="max-w-sm mx-auto">
            @verbatim
                <x-tooltip text="Saves the form">
                    <x-button label="Save" primary />
                </x-tooltip>
            @endverbatim
        </x-slot>
    </x-docs::code.preview>

    <x-docs::subtitle id="tooltip-positions" title="Tooltip Positions" />

    <x-docs::text>
        The position is <x-docs::mark>top</x-docs::mark> by default. Add <x-docs::mark>-start</x-docs::mark> or <x-docs::mark>-end</x-docs::mark> to align it, as in <x-docs::mark>bottom-start</x-docs::mark>.
    </x-docs::text>

    <x-docs::code.preview language="blade">
        <x-slot name="slot" class="max-w-sm mx-auto">
            @verbatim
                <div class="flex gap-4">
                    <x-tooltip text="On the top"><x-button label="Top" /></x-tooltip>
                    <x-tooltip text="On the right" position="right"><x-button label="Right" /></x-tooltip>
                    <x-tooltip text="On the bottom" position="bottom"><x-button label="Bottom" /></x-tooltip>
                    <x-tooltip text="On the left" position="left"><x-button label="Left" /></x-tooltip>
                </div>
            @endverbatim
        </x-slot>
    </x-docs::code.preview>

    <x-docs::subtitle id="tooltip-delay" title="Tooltip Delay" />

    <x-docs::text>
        Set how many milliseconds to wait before it opens.
    </x-docs::text>

    <x-docs::code.preview language="blade">
        <x-slot name="slot" class="max-w-sm mx-auto">
            @verbatim
                <x-tooltip text="Opens after half a second" delay="500">
                    <x-button label="Wait" />
                </x-tooltip>
            @endverbatim
        </x-slot>
    </x-docs::code.preview>

    <x-docs::subtitle id="tooltip-api" title="Tooltip API" />

    @livewire("component-api", ['items' => WireUiDocs::getComponentApi('tooltip')])
</div>
