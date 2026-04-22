@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Lands</h1>
    <a href="{{ route('admin.lands.create') }}" class="btn btn-primary">Add Land</a>
</div>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead><tr><th>Title</th><th>Price</th><th>State</th><th>District</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($lands as $land)
            <tr>
                <td>{{ $land->title }}</td>
                <td>{{ number_format($land->price_total, 2) }} ({{ ucfirst($land->price_type) }})</td>
                <td>{{ $land->state->name }}</td>
                <td>{{ $land->district->name }}</td>
                <td>{{ ucfirst($land->status) }}</td>
                <td class="d-flex gap-2">
                    <a href="{{ route('admin.lands.edit', $land) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.lands.destroy', $land) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Delete this land?')">Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No land records.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $lands->links() }}
@endsection
