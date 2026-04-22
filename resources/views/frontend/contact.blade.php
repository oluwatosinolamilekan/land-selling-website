@extends('layouts.frontend')

@section('content')
<section class="container py-5">
    <h1>{{ $siteSettings?->contact_title }}</h1>
    <p>{{ $siteSettings?->contact_content }}</p>

    <form method="POST" action="{{ route('inquiry.store') }}" class="row g-3 mt-2">
        @csrf
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input name="phone" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Subject</label>
            <input name="subject" class="form-control">
        </div>
        <div class="col-12">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4" required></textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-primary-custom">Submit Inquiry</button>
        </div>
    </form>
</section>
@endsection
