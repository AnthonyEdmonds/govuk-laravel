@props([
    'action',
    'hint' => null,
    'id' => $name,
    'label' => 'Search',
    'labelSize' => 'm',
    'method' => 'get',
    'name',
    'value' => null,
])

<x-govuk::form
    :action="$action"
    :method="$method"
>
    <x-govuk::form-group name="{{ $name }}">
        <x-govuk::form-group.label
            :id="$id"
            :label="$label"
            :label-size="$labelSize"
        />
        <x-govuk::form-group.hint :id="$id" :hint="$hint" />
        <x-govuk::form-group.error :id="$id" :name="$name" />

        <x-govuk::input.search
            :id="$id"
            :name="$name"
            :value="$value"
        />
    </x-govuk::form-group>

    {{ $slot }}
</x-govuk::form>
