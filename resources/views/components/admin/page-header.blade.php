@props(['title', 'action' => null, 'actionLabel' => null] )

<div class="d-flex justify-content-between align-items-center mb-4 ">
    <h1 class="d-flex justify-content-between align-items-center mb-4"></h1>

    @if($action && $actionLabel)
        <a href="{{ $action }}" class="btn btn-primary btn-sm">
            {{ $actionLabel }}
        </a>
    @endif
</div>
