<?php

namespace App\Exports;

use App\Models\Operator;
use App\Models\WorkLog;
use App\Services\WorkLogQuery;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class WorkLogsExport implements Export, WithMultipleSheets
{
    public function __construct(private readonly array $filters) {}

    public function sheets(): array
    {
        $query = app(WorkLogQuery::class)->apply(WorkLog::query(), $this->filters);
        $logs = $query->with(['operator', 'equipment', 'customerProject', 'creator', 'editor'])->orderBy('operator_id')->orderBy('work_date')->get();
        $usedTitles = [];
        $sheets = [];

        foreach ($logs->groupBy('operator_id') as $operatorId => $operatorLogs) {
            $operator = Operator::findOrFail($operatorId);
            $title = $this->sheetTitle($operator->name, $usedTitles);
            $sheets[] = new OperatorWorkLogSheet(
                $operator,
                $operatorLogs,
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
