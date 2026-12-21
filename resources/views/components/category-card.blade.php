@props([
    'category',
    'href'=>'#'
])

<a href="{{ route('admin.categories.show', $category) }}" class="text-decoration-none d-block red-card-hover">
    <div class="card bg-body-tertiary border-0 text-center h-100 ratio ratio-1x1">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">

            {{--     icon     --}}
                <div class="mb-3">
                    <i class="bi bi-box fs-1 text-secondary"></i>
                </div>

            {{--     title     --}}
            <span class="text-white fw-medium">{{ $category->name }}</span>

        </div>
    </div>


</a>
