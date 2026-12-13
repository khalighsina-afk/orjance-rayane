@props([
    'title' => 'عنوان' ,
    'value' => '$0',
     'color'=>'body',
      'col' => 'col-12 col-md-4'
])


<div class="{{ $col }}">
    <div class="card bg-body-tertiary border-0 red-card-hover">
        <div class="card-body">
            {{--     icon     --}}
    {{--        <div>--}}
    {{--            <x-admin.icon />--}}
    {{--        </div>--}}

            {{--     title     --}}
            <div>
                <p class="text-secondary small mb-1">{{ $title }}</p>
                <h3 class="fw-bold mb-0 text-{{ $color }}">{{ $value }}</h3>
            </div>
        </div>
    </div>

</div>






