<x-layouts.admin :page-title="$category->name">
    <x-admin.page-header :title="$category->name" />

    <form method="GET" class="mb-4">
        @csrf
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="جستجو..."
                value=" {{ request('search') }}">

            <button  type="submit" class="btn btn-secondary"></button>
        </div>
    </form>

        @forelse($products as $product)
            <x-product-card-wide :product="$product" />
        @empty
            <p class="text-secondary">محصولی یافت نشد...</p>
        @endforelse

</x-layouts.admin>
