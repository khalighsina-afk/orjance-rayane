@props([
    'action' => '',
    'placeholder' => 'جستجو...'
])

<form method="GET" action="{{ $action }}" class="mb-4">
    @csrf
    <div class="input-group flex-row-reverse">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="{{ $placeholder }}"
            value=" {{ request('search') }}">
        <button  type="submit" class="btn btn-secondary btn-search">
            <i class="bi bi-search "></i>
        </button>
    </div>
</form>
