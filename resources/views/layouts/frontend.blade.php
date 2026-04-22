<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteSettings?->website_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $siteSettings?->primary_color }};
            --secondary-color: {{ $siteSettings?->secondary_color }};
        }
        .bg-primary-custom { background-color: var(--primary-color) !important; }
        .text-primary-custom { color: var(--primary-color) !important; }
        .btn-primary-custom { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
        .btn-primary-custom:hover { background: var(--secondary-color); border-color: var(--secondary-color); color: #fff; }
        .hero {
            background-color: var(--secondary-color);
            @if($siteSettings?->banner_image_path)
                background-image: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)), url('{{ asset('storage/'.$siteSettings->banner_image_path) }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            @endif
            min-height: 42vh;
            color: #fff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            @if($siteSettings?->logo_path)
                <img src="{{ asset('storage/'.$siteSettings->logo_path) }}" alt="logo" height="36" class="me-2">
            @endif
            {{ $siteSettings?->website_name }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('listings') }}">Land Listings</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="container mt-3"><div class="alert alert-success">{{ session('success') }}</div></div>
@endif

@yield('content')

<footer class="py-4 mt-5 border-top">
    <div class="container d-flex justify-content-between">
        <small>{{ now()->year }} {{ $siteSettings?->website_name }}</small>
        <small>{{ $siteSettings?->footer_note }}</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
