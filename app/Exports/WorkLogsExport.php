<?php

namespace App\Exports;

use App\Models\Equipment;
use App\Models\WorkLog;
use App\Services\WorkLogQuery;
use App\Support\EquipmentCodeSorter;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class WorkLogsExport implements Export, WithMultipleSheets
{
    public function __construct(private readonly array $filters) {}

    public function sheets(): array
    {
        $query = app(WorkLogQuery::class)->apply(WorkLog::query(), $this->filters);
        $logs = $query->with(['operator', 'equipment', 'creator', 'editor'])->orderBy('work_date')->get()
            ->sortBy(fn ($log) => EquipmentCodeSorter::key($log->equipment->code))
            ->values();
        $usedTitles = [];
        $sheets = [];

        foreach ($logs->groupBy('equipment_id') as $equipmentId => $equipmentLogs) {
            $equipment = Equipment::findOrFail($equipmentId);
            $title = $this->sheetTitle($equipment->code, $usedTitles);
            $sheets[] = new EquipmentWorkLogSheet(
                $equipment,
                $equipmentLogs,
                $this->filters['date_from'] ?? null,
                $this->filters['date_to'] ?? null,
                $title,
            );
        }

        return $sheets ?: [new EmptyWorkLogSheet];
    }

    private function sheetTitle(string $name, array &$usedTitles): string
    {
        $title = preg_replace('/[:\\\\\/?*\\[\\]]/', '-', $name);
        $title = substr(trim($title), 0, 31) ?: 'Operator';
        $base = $title;
        $counter = 2;
        while (in_array($title, $usedTitles, true)) {
            $suffix = ' '.$counter;
            $title = substr($base, 0, 31 - strlen($suffix)).$suffix;
            $counter++;
        }
        $usedTitles[] = $title;

        return $title;
    }
}
