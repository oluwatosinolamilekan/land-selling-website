@extends('layouts.admin')

@section('content')
<h1 class="mb-3">Inquiries</h1>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Land</th><th>Message</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($inquiries as $inquiry)
            <tr>
                <td>{{ $inquiry->name }}</td>
                <td>{{ $inquiry->email }}</td>
                <td>{{ $inquiry->phone }}</td>
                <td>{{ $inquiry->subject }}</td>
                <td>{{ $inquiry->land?->title ?? '-' }}</td>
                <td>{{ $inquiry->message }}</td>
                <td>{{ $inquiry->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="7">No inquiries yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $inquiries->links() }}
@endsection
