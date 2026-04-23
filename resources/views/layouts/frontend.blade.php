<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteSettings?->website_name }}</title>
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
<body class="bg-slate-50 text-slate-900">
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if($siteSettings?->logo_path)
                <img src="{{ asset('storage/'.$siteSettings->logo_path) }}" alt="logo" class="h-9 w-9 rounded-md object-cover">
            @endif
            <span class="text-lg font-bold tracking-tight">{{ $siteSettings?->website_name }}</span>
        </a>
        <button
            id="mobileMenuButton"
            type="button"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700 md:hidden"
            aria-controls="mobileMenu"
            aria-expanded="false"
        >
            <span class="sr-only">Open menu</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm1 4a1 1 0 100 2h12a1 1 0 100-2H4z" clip-rule="evenodd" />
            </svg>
        </button>
        <nav class="hidden items-center gap-6 text-sm font-medium md:flex">
            <a href="{{ route('home') }}" class="text-slate-700 transition hover:text-brand">Home</a>
            <a href="{{ route('about') }}" class="text-slate-700 transition hover:text-brand">About</a>
            <a href="{{ route('listings') }}" class="text-slate-700 transition hover:text-brand">Listings</a>
            <a href="{{ route('shortlist') }}" class="text-slate-700 transition hover:text-brand">
                Shortlist ({{ count(session('shortlisted_land_ids', [])) }})
            </a>
            <a href="{{ route('contact') }}" class="text-slate-700 transition hover:text-brand">Contact</a>
            <a href="{{ route('admin.login') }}" class="rounded-full bg-brand px-4 py-2 text-white transition hover:bg-brandDark">Admin</a>
        </nav>
    </div>
    <nav id="mobileMenu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
        <div class="flex flex-col gap-3 text-sm font-medium">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Home</a>
            <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">About</a>
            <a href="{{ route('listings') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Listings</a>
            <a href="{{ route('shortlist') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">
                Shortlist ({{ count(session('shortlisted_land_ids', [])) }})
            </a>
            <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-brand">Contact</a>
            <a href="{{ route('admin.login') }}" class="rounded-lg bg-brand px-3 py-2 text-center text-white transition hover:bg-brandDark">Admin</a>
        </div>
    </nav>
</header>

@if(session('success'))
    <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    </div>
@endif

<main>
    @yield('content')
</main>

<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <p>{{ now()->year }} {{ $siteSettings?->website_name }}</p>
        <p>{{ $siteSettings?->footer_note }}</p>
    </div>
</footer>

@yield('scripts')
<script>
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuButton?.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.toggle('hidden');
        mobileMenuButton.setAttribute('aria-expanded', String(!isHidden));
    });
</script>
</body>
</html>
