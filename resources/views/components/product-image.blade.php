@props([
    'width' => 80
    ])


{{--@php--}}
{{--    $classes = match($size){--}}
{{--        'sm' => 'width: 48px; height: 48px',--}}
{{--        'md','default' => 'width: 80px; height: 80px',--}}
{{--        'lg' => 'width: 300px; height: 300px',--}}
{{--};--}}
{{--@endphp--}}
<img src="https://images.placeholders.dev/{{ $width }}x{{ $width }}" alt="" class="rounded object-fit-cover img-fluid">
