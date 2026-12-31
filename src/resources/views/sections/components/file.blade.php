<div>
    <x-slot name="summary">
        <x-docs::summary>
            <x-docs::summary.header href="#file-simple" label="File Simple" />

            <x-docs::summary.header href="#file-multiple" label="File Multiple" />

            <x-docs::summary.header href="#file-component" label="File Component" />

            <x-docs::summary.header href="#file-text" label="File Text" />

            <x-docs::summary.header href="#file-api" label="File API" />
        </x-docs::summary>
    </x-slot>

    <x-docs::title id="file" title="File" />

    <x-docs::text>
        The file component uploads files with Livewire. It accepts drag and drop, shows the progress, previews the images and lets the user remove a file before saving.
    </x-docs::text>

    <x-alert title="Information!" class="my-4" info>
        This component has the label, corner, icon, description and validation options of the
        <x-link href="/components/input" info>Input</x-link>.
    </x-alert>

    <x-docs::subtitle id="file-simple" title="File Simple" />

    <x-docs::text>
        Add the <x-docs::mark>WithFileUploads</x-docs::mark> trait to your Livewire component, as in any Livewire upload. The component needs a <x-docs::mark>wire:model</x-docs::mark>.
    </x-docs::text>

    <x-docs::code.block language="blade">
        @verbatim
            <x-file label="Avatar" wire:model="avatar" accept="image/*" />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="file-multiple" title="File Multiple" />

    <x-docs::text>
        With <x-docs::mark>multiple</x-docs::mark> the model is an array.
    </x-docs::text>

    <x-docs::code.block language="blade">
        @verbatim
            <x-file label="Photos" wire:model="photos" accept="image/*" multiple />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="file-component" title="File Component" />

    <x-docs::text>
        Validate and store the files as Livewire describes. The error of each file shows below the field.
    </x-docs::text>

    <x-docs::code.block language="php">
        @verbatim
            use Livewire\Component;
            use Livewire\WithFileUploads;

            class EditGallery extends Component
            {
                use WithFileUploads;

                public array $photos = [];

                public function save(): void
                {
                    $this->validate(['photos.*' => ['image', 'max:2048']]);

                    foreach ($this->photos as $photo) {
                        $photo->store('photos');
                    }
                }
            }
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="file-text" title="File Text" />

    <x-docs::text>
        Change the text of the drop area.
    </x-docs::text>

    <x-docs::code.block language="blade">
        @verbatim
            <x-file label="Contract" wire:model="contract" accept=".pdf" text="Drop the signed PDF here" />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="file-api" title="File API" />

    @livewire("component-api", ['items' => WireUiDocs::getComponentApi('file')])
</div>
