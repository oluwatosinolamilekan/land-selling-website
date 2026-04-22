@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold tracking-tight text-slate-900">Inquiries</h1>
    <p class="mt-1 text-sm text-slate-500">Review all messages submitted from contact and listing forms.</p>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Phone</th><th class="px-4 py-3">Subject</th><th class="px-4 py-3">Land</th><th class="px-4 py-3">Message</th><th class="px-4 py-3">Date</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($inquiries as $inquiry)
            <tr>
                <td class="px-4 py-3 font-medium text-slate-800">{{ $inquiry->name }}</td>
                <td class="px-4 py-3 text-slate-700">{{ $inquiry->email }}</td>
                <td class="px-4 py-3 text-slate-700">{{ $inquiry->phone }}</td>
                <td class="px-4 py-3 text-slate-700">{{ $inquiry->subject }}</td>
                <td class="px-4 py-3 text-slate-700">{{ $inquiry->land?->title ?? '-' }}</td>
                <td class="max-w-sm px-4 py-3 text-slate-700">{{ $inquiry->message }}</td>
                <td class="px-4 py-3 text-slate-500">{{ $inquiry->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">No inquiries yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $inquiries->links() }}</div>
@endsection
