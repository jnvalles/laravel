@props(['type' => 'info'])

<div {{ $attributes->merge(['class' => "alert theme-{$type}"]) }} role="alert">
    {{ $slot }}
</div>
