@extends('layouts.frontend')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-brand">Why Choose Us</p>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $siteSettings?->about_title }}</h1>
            <p class="mt-5 text-base leading-7 text-slate-600">{{ $siteSettings?->about_content }}</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Verified Land Listings</h3>
                <p class="mt-2 text-sm text-slate-600">Every listing includes clear pricing, location metadata, and availability status.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Transparent Process</h3>
                <p class="mt-2 text-sm text-slate-600">From first inquiry to final decision, information stays clear and accessible.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Location Intelligence</h3>
                <p class="mt-2 text-sm text-slate-600">Search by state and district to focus only on relevant opportunities.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900">Dedicated Support</h3>
                <p class="mt-2 text-sm text-slate-600">Reach out anytime and our team responds quickly to your land inquiries.</p>
            </div>
        </div>
    </div>
</section>
@endsection
