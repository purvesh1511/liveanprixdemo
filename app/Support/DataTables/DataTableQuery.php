<?php

namespace App\Support\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Applies DataTables server-side searching, ordering and pagination to an
 * Eloquent query while enforcing column whitelists to prevent injection.
 */
final class DataTableQuery
{
    /**
     * @param  array<int, string>  $searchable  Columns safe to search with LIKE.
     * @param  array<int, string>  $sortable    Columns safe to order by.
     * @return array{draw: int, recordsTotal: int, recordsFiltered: int, models: Collection}
     */
    public static function apply(
        Builder $query,
        DataTableRequest $request,
        array $searchable,
        array $sortable,
        string $defaultOrderBy,
        string $defaultDirection = 'asc',
        int $maxLength = 1000,
    ): array {
        $recordsTotal = (clone $query)->count();

        if ($request->search !== '' && $searchable !== []) {
            $term = '%' . self::escapeLike($request->search) . '%';

            $query->where(function (Builder $builder) use ($searchable, $term): void {
                foreach ($searchable as $column) {
                    $builder->orWhere($column, 'like', $term);
                }
            });
        }

        $recordsFiltered = (clone $query)->count();

        $orderBy = in_array($request->orderColumn, $sortable, true)
            ? $request->orderColumn
            : $defaultOrderBy;
        $direction = $request->orderColumn !== null
            ? $request->orderDirection
            : $defaultDirection;

        $query->orderBy($orderBy, $direction);

        if ($request->wantsAllRows()) {
            $models = $query->limit(min($recordsFiltered, $maxLength))->get();
        } else {
            $length = min(max($request->length, 1), $maxLength);
            $models = $query->skip($request->start)->take($length)->get();
        }

        return [
            'draw' => $request->draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'models' => $models,
        ];
    }

    private static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}