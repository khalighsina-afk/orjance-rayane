<x-layouts.admin >
    <x-admin.page-header :title="$product->name" :category="$product->category">
        <x-button href="#" color="primary"><i class="bi bi-pencil"></i></x-button>
        <x-button href="#" color="danger"><i class="bi bi-x-octagon"></i></x-button>
        <x-button href="#" color="success"><i class="bi bi-plus"></i></x-button>
    </x-admin.page-header>


    {{--     Main info     --}}

    <div class="d-flex flex-column flex-md-row gap-2 gap-md-4 align-items-start">
        {{--image--}}
        <div class="text-center text-md-start p-2" style="flex-shrink: 0;">
            <x-product-image :width="300"/>
        </div>

        <div class="flex-grow-1">
            <h3 class="mb-4">
                <span class="text-secondary small ">عنوان:</span>
                <span class="text-silver fw-bold">{{ $product->name }}</span>
            </h3>
            <h4>
                <span class="text-secondary small ">قیمت:</span>
                <span class="text-success fw-bold">{{ toPersianNumbers($product->price) }}$</span>
            </h4>
            <h6>
                <span class="text-secondary small">تعداد در انبار:</span>
                <span class="text-silver small">{{ toPersianNumbers($product->quantity) }}</span>
            </h6>
            <h6>
                <span class="text-secondary small">{{ $product->category->name }}</span>
            </h6>
            <h6>
                <span class="text-secondary small">تاریخ ایجاد: {{ toPersianNumbers(toShamsi($product->created_at)) }}</span>
            </h6>
        </div>

    </div>

    {{--      Description      --}}
    <div class="mt-4 ">
        <h5 class="text-secondary text-alabaster">توضیحات</h5>
        <x-product-description description="{{$product->description}}" />
    </div>

    {{--      Purchase history      --}}
    <div class="mt-4">
        <x-purchase-history-table :purchases="$purchases" />

        {{--TODO: Add sales chart (chart.js)--}}

    </div>

</x-layouts.admin>


