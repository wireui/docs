<div>
    <x-slot name="summary">
        <x-docs::summary>
            <x-docs::summary.header href="#tags-simple" label="Tags Simple" />

            <x-docs::summary.header href="#tags-max" label="Tags Max" />

            <x-docs::summary.header href="#tags-validation" label="Tags Validation" />

            <x-docs::summary.header href="#tags-form" label="Tags Without Livewire" />

            <x-docs::summary.header href="#tags-api" label="Tags API" />
        </x-docs::summary>
    </x-slot>

    <x-docs::title id="tags" title="Tags" />

    <x-docs::text>
        The tags component edits a list of texts, such as emails or categories, in a single field.
    </x-docs::text>

    <x-alert title="Information!" class="my-4" info>
        This component has the label, corner, icon, description and validation options of the
        <x-link href="/components/input" info>Input</x-link>.
    </x-alert>

    <x-docs::subtitle id="tags-simple" title="Tags Simple" />

    <x-docs::text>
        The model is an array of strings. A tag is added with Enter, with a comma, when pasting a list or when leaving the field. Backspace removes the last tag. Empty and repeated tags are ignored.
    </x-docs::text>

    <x-docs::code.block language="blade">
        @verbatim
            <x-tags label="Emails" placeholder="Type an email and press Enter" wire:model="emails" />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="tags-max" title="Tags Max" />

    <x-docs::text>
        Limit how many tags the field accepts.
    </x-docs::text>

    <x-docs::code.block language="blade">
        @verbatim
            <x-tags label="Categories" wire:model="categories" :max="3" />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="tags-validation" title="Tags Validation" />

    <x-docs::text>
        Validate the list and each tag in your Livewire component.
    </x-docs::text>

    <x-docs::code.block language="php">
        @verbatim
            $this->validate([
                'emails' => ['required', 'array', 'max:5'],
                'emails.*' => ['email'],
            ]);
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="tags-form" title="Tags Without Livewire" />

    <x-docs::text>
        In a normal form the field sends its list as JSON.
    </x-docs::text>

    <x-docs::code.block language="blade">
        @verbatim
            <x-tags name="categories" :value="['news', 'sports']" />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="tags-api" title="Tags API" />

    @livewire("component-api", ['items' => WireUiDocs::getComponentApi('tags')])
</div>
