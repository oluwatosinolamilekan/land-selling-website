<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '{{ $siteSettings?->primary_color }}',
                        brandDark: '{{ $siteSettings?->secondary_color }}',
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-slate-100 text-slate-900">
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-tight">Admin Panel</a>
        <button id="adminMenuToggle" type="button" class="inline-flex items-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 md:hidden" aria-expanded="false" aria-controls="adminMenu">
            Menu
        </button>
        <nav id="adminMenu" class="hidden w-full flex-col gap-2 text-sm font-medium md:flex md:w-auto md:flex-row md:items-center">
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Dashboard</a>
            <a href="{{ route('admin.lands.index') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Lands</a>
            <a href="{{ route('admin.settings.edit') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Settings</a>
            <a href="{{ route('admin.inquiries.index') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Inquiries</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="rounded-lg bg-slate-900 px-3 py-2 text-white transition hover:bg-slate-700">Logout</button>
            </form>
        </nav>
    </div>
</header>
<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
    @endif
    @yield('content')
</div>
<script>
    const adminMenuToggle = document.getElementById('adminMenuToggle');
    const adminMenu = document.getElementById('adminMenu');

    adminMenuToggle?.addEventListener('click', function () {
        const isHidden = adminMenu.classList.contains('hidden');
        adminMenu.classList.toggle('hidden', !isHidden);
        adminMenuToggle.setAttribute('aria-expanded', String(isHidden));
    });
</script>
@yield('scripts')
</body>
</html>
