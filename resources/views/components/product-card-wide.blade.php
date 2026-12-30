@props([
    'product',
    'inCategory' => 'true'
])
<div
    class="card bg-body-tertiary border-0 mb-3 d-block wide-card-3d"
    onclick="window.location='{{ route('admin.products.product-show', $product) }}'"
    style="cursor: pointer">

    <div class="card-body d-flex gap-3 align-items-center">

        {{--     icon     --}}
        <div class="d-flex align-items-center justify-content-center" style="width:80px; height:80px">
            <i class="bi bi-box fs-2 text-secondary "></i>
        </div>

        {{--     info     --}}
        <div class="flex-grow-1">
            <h6 class="text-white mb-1">{{ $product->name }}</h6>
            <p class="text-secondary small mb-1 ">قیمت: {{ number_format($product->price) }}</p>
            <p class="text-secondary small mb-0 ">موجودی: {{ number_format($product->quantity) }}</p>
        </div>

        {{--     category     --}}
        <div class="d-flex flex-column align-items-end gap-1">
            <x-button href="#" color="success" onclick="event.stopPropagation()">
                <i class="bi bi-cart-plus"></i>
            </x-button>
            <small class="{{ $inCategory ? 'text-secondary' : 'text-danger' }}">
                {{ $product->category->name }}
            </small>
        </div>


    </div>

</div>

