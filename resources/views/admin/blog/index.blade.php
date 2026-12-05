@extends('admin.layouts.app')

@section('title', 'Blog Posts')
@section('header', 'Blog Posts')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500"><span id="blog-count">0</span> posts total</p>
    <a href="{{ route('admin.blog.create') }}" class="bg-[#00ffb3] text-black font-bold px-5 py-2.5 rounded-xl text-sm hover:bg-[#00e6a0] transition">
        <i class="fas fa-plus mr-1"></i> Add Post
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table id="blog-table" class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Title</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Category</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Author</th>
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
        table: '#blog-table',
        url: @json(route('admin.blog.data')),
        countId: 'blog-count',
        emptyText: 'No blog posts found.',
        order: [[4, 'desc']],
        columns: [
            { data: 'title', name: 'title', render: (d) => `<span class="font-medium text-gray-800">${dt.escapeHtml(d)}</span>` },
            { data: 'category', name: 'category', orderable: false, render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d ?? '-')}</span>` },
            { data: 'author', name: 'author', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d ?? '-')}</span>` },
            { data: 'is_published', name: 'is_published', render: (d) => d
                ? '<span class="px-2 py-1 text-xs rounded-full bg-green-50 text-green-600">Published</span>'
                : '<span class="px-2 py-1 text-xs rounded-full bg-yellow-50 text-yellow-600">Draft</span>' },
            { data: 'published_at', name: 'published_at', render: (d) => `<span class="text-gray-500">${dt.escapeHtml(d ?? '-')}</span>` },
            { data: null, name: 'actions', orderable: false, searchable: false, className: 'text-right', render: (d, t, row) => dt.renderActions(row, 'Delete this post?') }
        ]
    });
});
</script>
@endpush