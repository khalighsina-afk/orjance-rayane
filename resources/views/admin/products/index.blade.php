<x-layouts.admin pageTitle="محصولات">
    <x-admin.page-header title="محصولات" />

    <div class="row g-4">
        @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg-3">
                <x-category-card :category="$category"></x-category-card>
            </div>
        @endforeach
    </div>



</x-layouts.admin>



