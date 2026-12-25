<x-layouts.admin :pageTitle="$product->name">
    <x-admin.page-header :title="$product->name">

        {{--edit and delete buttons--}}

    </x-admin.page-header>


    {{--     Main info     --}}


    <div class="row g-4 align-items-start">
        {{--image--}}
        <div class="col-12 col-md-4">
            <x-product-image :width="300"/>
        </div>

        <div class="col-12 col-md-8">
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
    <div class="mt-4">
        {{--Description--}}
    </div>

    {{--      Purchase history      --}}
    <div class="mt-4">
        <x-purchase-history-table :purchases="$purchases" />

        {{--TODO: Add sales chart (chart.js)--}}

    </div>

</x-layouts.admin>


