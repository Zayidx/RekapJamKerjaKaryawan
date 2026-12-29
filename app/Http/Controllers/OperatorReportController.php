<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkLogRequest;
use App\Http\Requests\UpdateWorkLogRequest;
use App\Models\CustomerProject;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\WorkLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OperatorReportController extends Controller
{
    public function dashboard(): View
    {
        $operator = auth()->user()->operator;
        abort_unless($operator, 403);

        return view('operator.dashboard', [
            'operator' => $operator,
            'totalHours' => $operator->workLogs()->sum('work_hours'),
            'reportCount' => $operator->workLogs()->count(),
            'recent' => $operator->workLogs()->with('equipment')->latest('work_date')->limit(5)->get(),
        ]);
    }

    public function index(): View
    {
        $operator = auth()->user()->operator;
        abort_unless($operator, 403);

        return view('operator.history', [
            'reports' => $operator->workLogs()->with('equipment')->latest('work_date')->paginate(15),
        ]);
    }

    public function create(): View
    {
        $operator = auth()->user()->operator;
        abort_unless($operator, 403);

        return view('operator.reports.form', [
            'operator' => $operator,
            'operators' => Operator::query()->where('is_active', true)->orderBy('name')->get(),
            'equipment' => Equipment::query()->where('is_active', true)->orderBy('name')->get(),
            'customerProjects' => CustomerProject::query()->where('is_active', true)->orderBy('customer_name')->orderBy('project_name')->get(),
            'report' => null,
        ]);
    }

    public function store(StoreWorkLogRequest $request): RedirectResponse
    {
        $operator = auth()->user()->operator;
        abort_unless($operator, 403);
        if ((int) $request->integer('operator_id') !== $operator->id) {
            throw ValidationException::withMessages(['operator_id' => 'Anda hanya dapat membuat laporan untuk operator akun Anda.']);
        }

        $data = $request->validated();
        $data['operator_id'] = $operator->id;
        $data['created_by'] = auth()->id();
        WorkLog::create($data);

        return redirect()->route('operator.history')->with('success', 'Laporan berhasil disimpan.');
    }

    public function edit(WorkLog $workLog): View
    {
        Gate::authorize('update', $workLog);
        $operator = auth()->user()->operator;
        abort_unless($operator, 403);

        return view('operator.reports.form', [
            'operator' => $operator,
            'operators' => Operator::query()->where('is_active', true)->orderBy('name')->get(),
            'equipment' => Equipment::query()->where('is_active', true)->orderBy('name')->get(),
            'customerProjects' => CustomerProject::query()->where('is_active', true)->orderBy('customer_name')->orderBy('project_name')->get(),
            'report' => $workLog,
        ]);
    }

    public function update(UpdateWorkLogRequest $request, WorkLog $workLog): RedirectResponse
    {
        Gate::authorize('update', $workLog);
        $operator = auth()->user()->operator;
        abort_unless($operator, 403);
        if ((int) $request->integer('operator_id') !== $operator->id) {
            throw ValidationException::withMessages(['operator_id' => 'Anda tidak dapat memindahkan laporan ke operator lain.']);
        }

        $data = $request->validated();
        $data['operator_id'] = $operator->id;
        $data['edited_by'] = auth()->id();
        $workLog->update($data);

        return redirect()->route('operator.history')->with('success', 'Laporan berhasil diperbarui.');
    }
}
