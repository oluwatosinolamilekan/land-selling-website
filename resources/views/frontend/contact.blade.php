@extends('layouts.frontend')

@section('content')
<section class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:px-8">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-brand">Get in Touch</p>
        <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $siteSettings?->contact_title }}</h1>
        <p class="mt-5 text-base leading-7 text-slate-600">{{ $siteSettings?->contact_content }}</p>
        <div class="mt-8 space-y-3 text-sm text-slate-600">
            <p class="rounded-xl border border-slate-200 bg-white px-4 py-3">Fast replies for all land purchase inquiries.</p>
            <p class="rounded-xl border border-slate-200 bg-white px-4 py-3">Share your preferred state and district for better recommendations.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('inquiry.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Name</label>
            <input name="name" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2" required>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input name="email" type="email" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2" required>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Phone</label>
            <input name="phone" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Subject</label>
            <input name="subject" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2">
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Message</label>
            <textarea name="message" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none ring-brand transition focus:ring-2" rows="5" required></textarea>
        </div>
        <div>
            <button class="w-full rounded-xl bg-brand px-4 py-3 text-sm font-semibold text-white transition hover:bg-brandDark">Submit Inquiry</button>
        </div>
    </form>
</section>
@endsection
