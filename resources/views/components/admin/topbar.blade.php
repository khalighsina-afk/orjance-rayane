@props(['pageTitle'=>'داشبورد'])

<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom px-4">
    <div class="container-fluid">

        {{--     Hamburger (mobile)     --}}
        <button type="button"
            class="btn btn-outline-secondary d-md-none"
            onclick="toggleSidebar()">
            ☰
        </button>
        {{--     End of Hamburger (mobile)     --}}

        {{--     Page Title     --}}
        <span class="navbar-brand mb-0 h6">
            {{ $pageTitle }}
        </span>
        {{--     End of Page Title   --}}

        {{--     Admin name + Logout     --}}
        <div class="d-flex align-items-center gap-3">
            <span class="text-secondary small d-none d-sm-inline">
                {{ auth()->user()->name ?? 'مدیر' }}
            </span>
            <form method="POST" action="#">
            {{--replace # with {{ route('logout') }}--}}
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">خروج</button>
            </form>
        </div>
        {{--     End of Admin name + Logout     --}}

    </div>
</nav>
