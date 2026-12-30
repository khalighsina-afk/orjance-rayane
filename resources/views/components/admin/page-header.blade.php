@props([
    'title',
     'action' => null,
      'actionLabel' => null,
      'category'=>null,
      ])

<div class="d-flex justify-content-between align-items-center mb-4 ">

    {{--     Title     --}}
    @if($category)
        <h5 class="h-4 mb-0 small text-secondary">{{ $category->name }}/{{ $title }}</h5>
    @else
        <h5 class="h-4 mb-0 small text-secondary">{{ $title }}</h5>
    @endif

    {{-- button's slot--}}
    <div class="d-flex gap-2">
        {{ $slot }}
    </div>


    @if($action && $actionLabel)
        <a href="{{ $action }}" class="btn btn-primary btn-sm">
            {{ $actionLabel }}
        </a>
    @endif
</div>
