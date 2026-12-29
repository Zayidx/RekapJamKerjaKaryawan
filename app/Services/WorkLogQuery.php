<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class WorkLogQuery
{
    public function apply(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['date_from'] ?? null, fn ($q, $date) => $q->whereDate('work_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($q, $date) => $q->whereDate('work_date', '<=', $date))
            ->when($filters['operator_id'] ?? null, fn ($q, $id) => $q->where('operator_id', $id))
            ->when($filters['equipment_id'] ?? null, fn ($q, $id) => $q->where('equipment_id', $id))
            ->with(['operator', 'equipment', 'creator', 'editor']);
    }

    public function sorted(Builder $query, array $filters): Builder
    {
        $sort = $filters['sort'] ?? 'work_date';
        $direction = ($filters['direction'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $columns = [
            'work_date' => 'work_date',
            'operator' => 'operator_id',
            'equipment' => 'equipment_id',
            'work_hours' => 'work_hours',
        ];
        $column = $columns[$sort] ?? 'work_date';

        return $query->orderBy($column, $direction)->orderBy('id', $direction);
    }
}
