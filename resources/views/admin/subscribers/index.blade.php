@extends('admin.layouts.app')

@section('title', 'Subscribers')
@section('header', 'Newsletter Subscribers')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500"><span id="subscribers-count">0</span> subscribers total</p>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="subscribers-table" class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Email</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Subscribed Date</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
jQuery(function () {
    const dt = AdminDataTable;
    dt.init({
        table: '#subscribers-table',
        url: @json(route('admin.subscribers.data')),
        countId: 'subscribers-count',
        emptyText: 'No subscribers found.',
        order: [[2, 'desc']],
        columns: [
            { data: 'email', name: 'email', render: (d) => `<a href="mailto:${dt.escapeHtml(d)}" class="font-medium text-gray-800 hover:text-blue-500 hover:underline">${dt.escapeHtml(d)}</a>` },
            { data: 'is_active', name: 'is_active', render: (d) => dt.statusBadge(d) },
            { data: 'created_at', name: 'created_at', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d ?? '-')}</span>` },
            { data: null, name: 'actions', orderable: false, searchable: false, className: 'text-right', render: (d, t, row) => dt.renderDeleteAction(row, 'Remove this subscriber?') }
        ]
    });
});
</script>
@endpush