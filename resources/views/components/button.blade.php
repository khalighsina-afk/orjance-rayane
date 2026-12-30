@props([
    'href' => null,
    'color'=> 'primary',
    'type' => 'button',
    'icon' => null
])

@if($href)
    <a href="{{ $href }}" class="btn btn-{{ $color }} btn-hover">
        @if($icon)
            <i class="bi bi-{{ $icon }}">{{ $slot }}</i>
        @endif
        {{ $slot }}

    </a>
@else
    <button type="{{ $type }}" class="btn btn-{{ $color }} btn-hover">
        @if($icon)
            <i class="bi bi-{{ $icon }}">{{ $slot }}</i>
        @endif
        {{ $slot }}
    </button>
@endif
