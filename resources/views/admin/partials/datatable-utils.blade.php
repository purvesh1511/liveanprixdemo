{{-- Shared helpers for server-side DataTables in the admin panel. --}}
<script>
window.AdminDataTable = (function () {
    'use strict';

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[char]));

    const statusBadge = (active) => active
        ? '<span class="px-2 py-1 text-xs rounded-full bg-green-50 text-green-600">Active</span>'
        : '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-500">Inactive</span>';

    const readBadge = (read) => read
        ? '<span class="px-2 py-1 text-xs rounded-full bg-green-50 text-green-600">Read</span>'
        : '<span class="px-2 py-1 text-xs rounded-full bg-red-50 text-red-600">Unread</span>';

    const link = (url, label, icon, classes) => `
        <a href="${escapeHtml(url)}" class="${classes} text-sm mr-3">
            <i class="${icon}"></i> ${label}
        </a>`;

    const actionButton = (action, url, label, icon, classes, confirmMessage) => `
        <button type="button" data-action="${action}" data-url="${escapeHtml(url)}"
                ${confirmMessage ? `data-confirm="${escapeHtml(confirmMessage)}"` : ''}
                class="${classes} text-sm mr-3">
            <i class="${icon}"></i> ${label}
        </button>`;

    const editLink = (row) => link(row.edit_url, 'Edit', 'fas fa-edit', 'text-blue-500 hover:text-blue-700');
    const viewLink = (row) => link(row.view_url, 'View', 'fas fa-eye', 'text-blue-500 hover:text-blue-700');
    const deleteButton = (row, confirmMessage) => actionButton('delete', row.delete_url, 'Delete', 'fas fa-trash', 'text-red-500 hover:text-red-700', confirmMessage);

    const renderActions = (row, confirmMessage) => editLink(row) + deleteButton(row, confirmMessage);
    const renderInquiryActions = (row, confirmMessage) => viewLink(row)
        + (row.is_read ? '' : actionButton('read', row.read_url, 'Mark Read', 'fas fa-check', 'text-green-500 hover:text-green-700', null))
        + deleteButton(row, confirmMessage);
    const renderDeleteAction = (row, confirmMessage) => deleteButton(row, confirmMessage);

    function submitMethod(url, method) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = csrfToken;

        const spoof = document.createElement('input');
        spoof.type = 'hidden';
        spoof.name = '_method';
        spoof.value = method;

        form.append(token, spoof);
        document.body.appendChild(form);
        form.submit();
    }

    function init(options) {
        const $table = jQuery(options.table);

        const instance = $table.DataTable({
            processing: true,
            serverSide: true,
            ajax: { url: options.url, dataSrc: 'data' },
            columns: options.columns,
            order: options.order || [],
            pageLength: options.pageLength || 10,
            lengthMenu: [10, 25, 50, 100],
            createdRow: options.createdRow || null,
            language: {
                processing: '<span class="text-gray-400">Loading&hellip;</span>',
                emptyTable: options.emptyText || 'No records found.',
                zeroRecords: options.emptyRecords || 'No matching records found.'
            },
            drawCallback: function () {
                if (!options.countId) return;
                const el = document.getElementById(options.countId);
                if (el) el.textContent = this.api().page.info().recordsTotal;
            }
        });

        $table.on('click', '[data-action]', function () {
            const action = this.dataset.action;

            if (action === 'delete' && !confirm(this.dataset.confirm || 'Delete this item?')) {
                return;
            }

            if (action === 'delete') {
                submitMethod(this.dataset.url, 'DELETE');
            } else if (action === 'read') {
                submitMethod(this.dataset.url, 'PATCH');
            }
        });

        return instance;
    }

    return {
        escapeHtml,
        statusBadge,
        readBadge,
        renderActions,
        renderInquiryActions,
        renderDeleteAction,
        submitMethod,
        init
    };
})();
</script>
