@props(['status'])

<span {{ $attributes->merge(['class' => 'badge theme-' . $status->color()]) }}>
    {{ $status->label() }}
</span>
