@extends('admin.layouts.app')

@section('title', 'Services')
@section('header', 'Services')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500"><span id="services-count">0</span> services total</p>
    <a href="{{ route('admin.services.create') }}" class="bg-[#00ffb3] text-black font-bold px-5 py-2.5 rounded-xl text-sm hover:bg-[#00e6a0] transition">
        <i class="fas fa-plus mr-1"></i> Add Service
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="services-table" class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Title</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Slug</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Category</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Sort</th>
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
        table: '#services-table',
        url: @json(route('admin.services.data')),
        countId: 'services-count',
        emptyText: 'No services found.',
        order: [[4, 'asc']],
        columns: [
            { data: 'title', name: 'title', render: (d) => `<span class="font-medium text-gray-800">${dt.escapeHtml(d)}</span>` },
            { data: 'slug', name: 'slug', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d)}</span>` },
            { data: 'category', name: 'category', render: (d) => `<span class="text-gray-500 capitalize">${dt.escapeHtml(d)}</span>` },
            { data: 'is_active', name: 'is_active', render: (d) => dt.statusBadge(d) },
            { data: 'sort_order', name: 'sort_order' },
            { data: null, name: 'actions', orderable: false, searchable: false, className: 'text-right', render: (d, t, row) => dt.renderActions(row, 'Delete this service?') }
        ]
    });
});
</script>
@endpush