<?php

namespace App\Http\Controllers;

use App\Exports\WorkLogsExport;
use App\Http\Requests\StoreWorkLogRequest;
use App\Http\Requests\UpdateWorkLogRequest;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\WorkLog;
use App\Models\WorkLogAudit;
use App\Services\SqlBackup;
use App\Services\WorkLogQuery;
use App\Support\EquipmentCodeSorter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function dashboard(Request $request, WorkLogQuery $query): View
    {
        $filters = $request->only(['date_from', 'date_to', 'operator_id', 'equipment_id', 'sort', 'direction']);
        $base = $query->apply(WorkLog::query(), $filters);
        $tabLogs = (clone $base)->with(['operator', 'equipment', 'creator', 'editor'])->get();
        $sort = $filters['sort'] ?? 'work_date';
        $descending = ($filters['direction'] ?? 'desc') !== 'asc';
        $sortKey = match ($sort) {
            'equipment' => 'equipment_id',
            'operator' => 'operator_id',
            'work_hours' => 'work_hours',
            default => 'work_date',
        };
        $equipmentTabs = $tabLogs->groupBy('equipment_id')->map(function ($logs) use ($sortKey, $descending): array {
            $reports = $logs->sortBy($sortKey, SORT_REGULAR, $descending)->values();

            return [
                'equipment' => $reports->first()->equipment,
                'reports' => $reports,
                'totalHours' => $reports->sum('work_hours'),
            ];
        })->sortBy(fn ($tab) => EquipmentCodeSorter::key($tab['equipment']->code))->values();
        if ($request->filled('equipment_tab') && ! $equipmentTabs->contains(fn ($tab) => (string) $tab['equipment']->id === (string) $request->input('equipment_tab'))) {
            $selectedEquipment = Equipment::find($request->input('equipment_tab'));
            if ($selectedEquipment) {
                $equipmentTabs->push(['equipment' => $selectedEquipment, 'reports' => collect(), 'totalHours' => 0]);
                $equipmentTabs = $equipmentTabs->sortBy(fn ($tab) => EquipmentCodeSorter::key($tab['equipment']->code))->values();
            }
        }
        $summary = [
            'hours' => (clone $base)->sum('work_hours'),
            'reports' => (clone $base)->count(),
            'equipment' => Equipment::where('is_active', true)->count(),
            'operators' => Operator::where('is_active', true)->count(),
        ];
        $topOperators = $tabLogs->groupBy('operator_id')->map(fn ($logs): array => [
            'name' => $logs->first()->operator->name,
            'reports' => $logs->count(),
            'hours' => $logs->sum('work_hours'),
        ])->sortByDesc('reports')->take(5)->values();
        $topEquipment = $equipmentTabs->filter(fn ($tab) => $tab['reports']->isNotEmpty())
            ->sortByDesc('totalHours')->take(5)->values();
        $topProjects = $tabLogs->groupBy('customer_project')->map(fn ($logs, $name): array => [
            'name' => $name,
            'reports' => $logs->count(),
            'hours' => $logs->sum('work_hours'),
        ])->sortByDesc('hours')->take(5)->values();

        return view('admin.dashboard', [
            'equipmentTabs' => $equipmentTabs,
            'summary' => $summary,
            'topOperators' => $topOperators,
            'topEquipment' => $topEquipment,
            'topProjects' => $topProjects,
            'filters' => $filters,
            'operators' => Operator::orderBy('name')->get(),
            'equipment' => EquipmentCodeSorter::sortCollection(Equipment::all()),
        ]);
    }

    public function edit(WorkLog $workLog): View
    {
        return view('admin.reports.edit', [
            'report' => $workLog->load(['operator', 'equipment', 'audits.user']),
            'operators' => Operator::orderBy('name')->get(),
            'equipment' => EquipmentCodeSorter::sortCollection(Equipment::all()),
        ]);
    }

    public function create(): View
    {
        return view('admin.reports.create', [
            'operators' => Operator::where('is_active', true)->orderBy('name')->get(),
            'equipment' => EquipmentCodeSorter::sortCollection(Equipment::where('is_active', true)->get()),
        ]);
    }

    public function store(StoreWorkLogRequest $request): RedirectResponse
    {
        WorkLog::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.dashboard')->with('success', 'Laporan berhasil disimpan.');
    }

    public function update(UpdateWorkLogRequest $request, WorkLog $workLog): RedirectResponse
    {
        $data = $request->validated();
        $data['edited_by'] = auth()->id();
        $old = $workLog->only(['equipment_id', 'operator_id', 'customer_project', 'work_date', 'work_hours']);

        DB::transaction(function () use ($workLog, $data, $old): void {
            $workLog->update($data);
            foreach ($data as $field => $value) {
                if ($field === 'edited_by' || (string) ($old[$field] ?? '') === (string) $value) {
                    continue;
                }
                WorkLogAudit::create([
                    'work_log_id' => $workLog->id,
                    'user_id' => auth()->id(),
                    'field' => $field,
                    'old_value' => $old[$field] ?? null,
                    'new_value' => $value,
                    'changed_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.dashboard', Arr::only($request->query(), [
            'date_from', 'date_to', 'operator_id', 'equipment_id', 'sort', 'direction', 'equipment_tab',
        ]))->with('success', 'Laporan dikoreksi dan audit log disimpan.');
    }

    public function destroy(Request $request, WorkLog $workLog): RedirectResponse
    {
        $workLog->delete();

        return redirect()->route('admin.dashboard', Arr::only($request->query(), [
            'date_from', 'date_to', 'operator_id', 'equipment_id', 'sort', 'direction', 'equipment_tab',
        ]))->with('success', 'Rekap berhasil dihapus.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['date_from', 'date_to', 'operator_id', 'equipment_id']);

        return Excel::download(new WorkLogsExport($filters), 'rekap-laporan.xlsx');
    }

    public function exportPage(): View
    {
        return view('admin.export', [
            'operators' => Operator::where('is_active', true)->orderBy('name')->get(),
            'equipment' => EquipmentCodeSorter::sortCollection(Equipment::where('is_active', true)->get()),
        ]);
    }

    public function backup(SqlBackup $backup): StreamedResponse
    {
        $dump = $backup->dump();
        $filename = 'rekap-jam-kerja-'.now()->format('Ymd-His').'.sql';

        return response()->streamDownload(function () use ($dump): void {
            echo $dump;
        }, $filename, [
            'Content-Type' => 'application/sql; charset=UTF-8',
        ]);
    }
}
