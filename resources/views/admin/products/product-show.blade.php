<x-layouts.admin :pageTitle="$product->name">
    <x-admin.page-header :title="$product->name">

        {{--edit and delete buttons--}}

    </x-admin.page-header>

    {{--     Main info     --}}
    <div class="row g-4">
        <div class="col-md-8">
            {{--Texts--}}
        </div>
        <div class="col-md-4">
            {{--Image placeholder--}}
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


