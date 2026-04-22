@extends('layouts.admin')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Lands</h1>
        <p class="mt-1 text-sm text-slate-500">Manage all land records from one place.</p>
    </div>
    <a href="{{ route('admin.lands.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Add Land</a>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Price</th><th class="px-4 py-3">State</th><th class="px-4 py-3">District</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($lands as $land)
            <tr>
                <td class="px-4 py-3 font-medium text-slate-800">{{ $land->title }}</td>
                <td class="px-4 py-3 text-slate-700">{{ number_format($land->price_total, 2) }} ({{ ucfirst($land->price_type) }})</td>
                <td class="px-4 py-3 text-slate-700">{{ $land->state->name }}</td>
                <td class="px-4 py-3 text-slate-700">{{ $land->district->name }}</td>
                <td class="px-4 py-3">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $land->status === 'available' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">{{ ucfirst($land->status) }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.lands.edit', $land) }}" class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">Edit</a>
                        <form action="{{ route('admin.lands.destroy', $land) }}" method="POST">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100" onclick="return confirm('Delete this land?')">Delete</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No land records.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $lands->links() }}</div>
@endsection
