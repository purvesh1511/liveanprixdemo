<?php

namespace App\Support\DataTables;

use Illuminate\Http\Request;

/**
 * Immutable value object describing a DataTables server-side request.
 *
 * Normalises and validates the raw query string so downstream query
 * builders never have to trust client input.
 */
final class DataTableRequest
{
    /**
     * @param  array<int, array{data: string, name: string, searchable: bool, orderable: bool}>  $columns
     */
    public function __construct(
        public readonly int $draw,
        public readonly int $start,
        public readonly int $length,
        public readonly string $search,
        public readonly ?string $orderColumn,
        public readonly string $orderDirection,
        public readonly array $columns,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $columns = array_map(
            static fn (array $column): array => [
                'data' => (string) data_get($column, 'data', ''),
                'name' => (string) (data_get($column, 'name') ?: data_get($column, 'data', '')),
                'searchable' => filter_var(data_get($column, 'searchable', false), FILTER_VALIDATE_BOOLEAN),
                'orderable' => filter_var(data_get($column, 'orderable', false), FILTER_VALIDATE_BOOLEAN),
            ],
            array_values((array) $request->input('columns', [])),
        );

        $orderIndex = data_get($request->input('order', []), '0.column');
        $orderColumn = is_numeric($orderIndex) && isset($columns[(int) $orderIndex])
            ? $columns[(int) $orderIndex]['name']
            : null;

        $direction = strtolower((string) data_get($request->input('order', []), '0.dir', 'asc'));

        return new self(
            draw: (int) $request->input('draw', 0),
            start: max(0, (int) $request->input('start', 0)),
            length: (int) $request->input('length', 10),
            search: trim((string) data_get($request->input('search', []), 'value', '')),
            orderColumn: $orderColumn,
            orderDirection: $direction === 'desc' ? 'desc' : 'asc',
            columns: $columns,
        );
    }

    public function wantsAllRows(): bool
    {
        return $this->length === -1;
    }
}
