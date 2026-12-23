@extends('admin.layouts.app')

@section('title', 'Blog Categories')
@section('header', 'Blog Categories')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500"><span id="categories-count">0</span> categories total</p>
    <a href="{{ route('admin.blog-categories.create') }}" class="bg-[#00ffb3] text-black font-bold px-5 py-2.5 rounded-xl text-sm hover:bg-[#00e6a0] transition">
        <i class="fas fa-plus mr-1"></i> Add Category
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="categories-table" class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Name</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Slug</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Posts</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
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
        table: '#categories-table',
        url: @json(route('admin.blog-categories.data')),
        countId: 'categories-count',
        emptyText: 'No categories found.',
        order: [[0, 'asc']],
        columns: [
            { data: 'name', name: 'name', render: (d) => `<span class="font-medium text-gray-800">${dt.escapeHtml(d)}</span>` },
            { data: 'slug', name: 'slug', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d)}</span>` },
            { data: 'posts_count', name: 'posts_count' },
            { data: 'is_active', name: 'is_active', render: (d) => dt.statusBadge(d) },
            { data: null, name: 'actions', orderable: false, searchable: false, className: 'text-right', render: (d, t, row) => dt.renderActions(row, 'Delete this category?') }
        ]
    });
});
</script>
@endpush