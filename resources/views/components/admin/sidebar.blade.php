<aside id="adminSidebar"
    class="admin-sidebar bg-body-tertiary border-start position-fixed vh-100 p-3"
    style="width:250px; right: 0; top:0; z-index:1040; overflow-y: auto;">

{{--    Close button (mobile)   --}}
    <button type="button"
            class="btn btn-sm btn-outline-secondary d-md-none mb-3"
            onclick="toggleSidebar()">
        ✕
    </button>
{{--    End of Close button (mobile)    --}}

    <a href="{{ route('admin.dashboard') }}" class="d-block text-white text-decoration-none fs-5 fw-bold mb-4">
        اورژانس رایانه
    </a>
    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a href="{{ route('admin.products.index') }}" class="nav-link text-white rounded px-3 py-2 ">محصولات</a>
        </li>
        <li>asdjlkajf</li>
        <li>asdjlkajf</li>
    </ul>
</aside>
