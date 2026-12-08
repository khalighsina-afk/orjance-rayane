<!doctype html>
<html lang="fa" dir="rtl" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'پنل مدیریت')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-admin.sidebar    />

    <div class="admin-content">
        <x-admin.topbar :pageTitle="$pageTitle ?? 'داشبورد'" />
        <main class="p-4">
        {{--{{ $slot }}--}}
        </main>
    </div>
</body>
</html>
