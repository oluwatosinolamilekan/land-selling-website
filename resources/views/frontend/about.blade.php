@extends('layouts.frontend')

@section('content')
<section class="container py-5">
    <h1 class="mb-3">{{ $siteSettings?->about_title }}</h1>
    <p>{{ $siteSettings?->about_content }}</p>
</section>
@endsection
