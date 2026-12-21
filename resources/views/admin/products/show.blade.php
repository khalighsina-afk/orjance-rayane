<x-layouts.admin :page-title="$category->name">
    <x-admin.page-header :title="$category->name" />


        <x-search-bar :action="route('admin.categories.show', $category)" placeholder="جستجو در محصولات" />

        @forelse($products as $product)
            <x-product-card-wide :product="$product" />
        @empty
            <p class="text-secondary">محصولی یافت نشد...</p>
        @endforelse

{{--        @if($otherProducts->count > 0)--}}
{{--            <hr>--}}
{{--            <h5 class="text-secondary mt-4">محصولات دیگر</h5>--}}
{{--            @foreach($otherProducts as $product)--}}
{{--                <x-product-card-wide :product="$product" :inCategory="false"></x-product-card-wide>--}}

{{--            @endforeach--}}
{{--        @endif--}}



</x-layouts.admin>
