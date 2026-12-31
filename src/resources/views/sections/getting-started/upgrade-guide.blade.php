<div>
    <x-slot name="summary">
        <x-docs::summary>
            <x-docs::summary.header href="#upgrade-requirements" label="Requirements" />

            <x-docs::summary.header href="#upgrade-config" label="Configuration" />

            <x-docs::summary.header href="#upgrade-tailwind" label="Tailwind CSS" />

            <x-docs::summary.header href="#upgrade-names" label="Component Names" />

            <x-docs::summary.header href="#upgrade-options" label="Component Options" />

            <x-docs::summary.header href="#upgrade-actions" label="Actions Trait" />

            <x-docs::summary.header href="#upgrade-views" label="Published Views" />

            <x-docs::summary.header href="#upgrade-text" label="Text In Notifications And Dialogs" />
        </x-docs::summary>
    </x-slot>

    <x-docs::title id="upgrade-guide" title="Upgrade Guide" />

    <x-docs::text>
        This guide covers the changes from WireUI 1.x to 2.x. Upgrade in a branch and check your pages one by one, because the components also changed their default look.
    </x-docs::text>

    <x-docs::subtitle id="upgrade-requirements" title="Requirements" />

    <x-docs::text>
        Version 2 needs PHP 8.2 or higher and Livewire 3 or higher.
    </x-docs::text>

    <x-docs::code.block language="bash">
        @verbatim
            composer require wireui/wireui:^2.0
            php artisan view:clear
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="upgrade-config" title="Configuration" />

    <x-docs::text>
        The configuration file has a new structure. Save your changes, delete <x-docs::mark>config/wireui.php</x-docs::mark>, publish it again and apply your changes to the new file.
    </x-docs::text>

    <x-docs::code.block language="bash">
        @verbatim
            php artisan vendor:publish --tag="wireui.config"
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="upgrade-tailwind" title="Tailwind CSS" />

    <x-docs::text>
        The views moved, so update the paths of your Tailwind configuration as the <x-link href="/getting-started/installation" teal>Installation</x-link> page shows.
    </x-docs::text>

    <x-docs::subtitle id="upgrade-names" title="Component Names" />

    <x-docs::text>
        These components have a new name:
    </x-docs::text>

    <x-docs::code.block language="bash">
        @verbatim
            <x-inputs.maskable />   ->  <x-maskable />
            <x-inputs.phone />      ->  <x-phone />
            <x-inputs.currency />   ->  <x-currency />
            <x-inputs.number />     ->  <x-number />
            <x-inputs.password />   ->  <x-password />
            <x-button.circle />     ->  <x-mini-button />
            <x-badge.circle />      ->  <x-mini-badge />
            <x-modal.card />        ->  <x-modal-card />
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="upgrade-options" title="Component Options" />

    <x-docs::text>
        These options changed:
    </x-docs::text>

    <x-docs::code.block language="bash">
        @verbatim
            <x-icon style="solid" />                    ->  <x-icon variant="solid" />
            <x-modal max-width="lg" />                  ->  <x-modal width="lg" />
            <x-button spinner loading-delay="long" />  ->  <x-button spinner.long />
        @endverbatim
    </x-docs::code.block>

    <x-docs::text>
        The <x-docs::mark>class</x-docs::mark> of a form component now goes to its outer element and not to the input. The card no
        longer has <x-docs::mark>card-classes</x-docs::mark>, <x-docs::mark>header-classes</x-docs::mark> and
        <x-docs::mark>footer-classes</x-docs::mark>, so put the classes on the component or on its slots.
    </x-docs::text>

    <x-docs::subtitle id="upgrade-actions" title="Actions Trait" />

    <x-docs::text>
        The trait of the notifications and dialogs has a new name.
    </x-docs::text>

    <x-docs::code.block language="php">
        @verbatim
            use WireUi\Traits\Actions;        // 1.x
            use WireUi\Traits\WireUiActions;  // 2.x
        @endverbatim
    </x-docs::code.block>

    <x-docs::subtitle id="upgrade-views" title="Published Views" />

    <x-docs::text>
        Version 1 published all views to <x-docs::mark>resources/views/vendor/wireui</x-docs::mark>, and version 2 ignores that folder. See <x-link href="/customize/components#component-views" teal>Component Views</x-link> to change a view in version 2.
    </x-docs::text>

    <x-docs::subtitle id="upgrade-text" title="Text In Notifications And Dialogs" />

    <x-docs::text>
        Since 1.20.3 and 2.6.1 the title and the description show as plain text. To keep markup that you trust in a notification, send it with <x-docs::mark>html</x-docs::mark>.
    </x-docs::text>

    <x-docs::code.block language="php">
        @verbatim
            $this->notification()->send([
                'title' => 'Saved',
                'description' => 'See <a href="/orders">your orders</a>.',
                'html' => true,
            ]);
        @endverbatim
    </x-docs::code.block>
</div>
