@extends('admin.layouts.app')

@section('title', 'Hire Inquiries')
@section('header', 'Hire Inquiries')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="hire-inquiries-table" class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Name</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Email</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Phone</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Service</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Date</th>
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
        table: '#hire-inquiries-table',
        url: @json(route('admin.hire-inquiries.data')),
        countId: null,
        emptyText: 'No hire inquiries found.',
        order: [[5, 'desc']],
        createdRow: (row, data) => { if (!data.is_read) row.classList.add('bg-blue-50/30'); },
        columns: [
            { data: 'name', name: 'name', render: (d) => `<span class="font-medium text-gray-800">${dt.escapeHtml(d)}</span>` },
            { data: 'email', name: 'email', render: (d) => `<a href="mailto:${dt.escapeHtml(d)}" class="text-gray-500 hover:text-blue-500 hover:underline">${dt.escapeHtml(d)}</a>` },
            { data: 'phone', name: 'phone', render: (d) => d ? `<a href="tel:${dt.escapeHtml(String(d).replace(/[^0-9+]/g, ''))}" class="text-gray-500 hover:text-blue-500 hover:underline">${dt.escapeHtml(d)}</a>` : '<span class="text-gray-400">-</span>' },
            { data: 'service_type', name: 'service_type', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d ?? '-')}</span>` },
            { data: 'is_read', name: 'is_read', render: (d) => dt.readBadge(d) },
            { data: 'created_at', name: 'created_at', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d ?? '-')}</span>` },
            { data: null, name: 'actions', orderable: false, searchable: false, className: 'text-right whitespace-nowrap', render: (d, t, row) => dt.renderInquiryActions(row, 'Delete this inquiry?') }
        ]
    });
});
</script>
@endpush