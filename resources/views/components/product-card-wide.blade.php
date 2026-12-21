@props([
    'product',
    'inCategory' => 'true'
])

<a href="{{ route('admin.products.product-show', $product) }}" class="text-decoration-none d-block mb-3 red-card-hover">
    <div class="card bg-body-tertiary border-0">
        <div class="card-body d-flex gap-3">

            {{--     icon     --}}
            <div class="flex-shrink-0" style="width:80px; height:80px">
                <i class="bi bi-box fs-2 text-secondary "></i>
            </div>

            <div class="flex-grow-1">
                <h6 class="text-white mb-1">{{ $product->name }}</h6>
                <p class="text-secondary small mb-1 ">قیمت: {{ number_format($product->price) }}</p>
                <p class="text-secondary small mb-0 ">موجودی: {{ number_format($product->quantity) }}</p>
            </div>

            <div class="align-self-end">
                <small class="{{ $inCategory ? 'text-secondary': 'text-danger' }}">
                    {{ $product->category->name }}
                </small>
            </div>
        </div>
    </div>
</a>
