<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerProjectRequest;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\StoreOperatorRequest;
use App\Http\Requests\UpdateCustomerProjectRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Http\Requests\UpdateOperatorRequest;
use App\Models\CustomerProject;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminMasterController extends Controller
{
    public function equipmentIndex(Request $request): View
    {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';
        $sort = in_array($sort, ['code', 'name', 'is_active', 'notes'], true) ? $sort : 'name';
        $perPage = min(100, max(10, (int) $request->integer('per_page', 20)));
        $equipment = Equipment::query()->orderBy($sort, $direction)->orderBy('id')->paginate($perPage)->withQueryString();

        return view('admin.master.equipment', compact('equipment', 'sort', 'direction', 'perPage'));
    }

    public function equipmentStore(StoreEquipmentRequest $request): RedirectResponse
    {
        Equipment::create($request->validated());

        return back()->with('success', 'Alat berhasil ditambahkan.');
    }

    public function equipmentUpdate(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        return back()->with('success', 'Alat berhasil diperbarui.');
    }

    public function equipmentDestroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return back()->with('success', 'Alat berhasil dihapus.');
    }

    public function operatorIndex(Request $request): View
    {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';
        $sort = in_array($sort, ['name', 'nip', 'contact', 'is_active'], true) ? $sort : 'name';
        $perPage = min(100, max(10, (int) $request->integer('per_page', 20)));
        $operators = Operator::with('user')->orderBy($sort, $direction)->orderBy('id')->paginate($perPage)->withQueryString();

        return view('admin.master.operators', compact('operators', 'sort', 'direction', 'perPage'));
    }

    public function operatorStore(StoreOperatorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $email = $data['account_email'] ?? null;
        $password = $data['account_password'] ?? null;
        unset($data['account_email'], $data['account_password']);
        DB::transaction(function () use ($data, $email, $password): void {
            $operator = Operator::create($data);
            if ($email) {
                $user = User::create(['name' => $data['name'], 'email' => $email, 'password' => Hash::make($password), 'role' => 'operator']);
                $operator->update(['user_id' => $user->id]);
            }
        });

        return back()->with('success', 'Operator berhasil ditambahkan.');
    }

    public function operatorUpdate(UpdateOperatorRequest $request, Operator $operator): RedirectResponse
    {
        $data = $request->validated();
        $email = $data['account_email'] ?? null;
        $password = $data['account_password'] ?? null;
        unset($data['account_email'], $data['account_password']);
        DB::transaction(function () use ($operator, $data, $email, $password): void {
            $operator->update($data);
            if ($email && ! $operator->user_id) {
                $user = User::create(['name' => $data['name'], 'email' => $email, 'password' => Hash::make($password), 'role' => 'operator']);
                $operator->update(['user_id' => $user->id]);
            } elseif ($email && $operator->user) {
                $updates = ['name' => $data['name'], 'email' => $email];
                if ($password) {
                    $updates['password'] = Hash::make($password);
                }
                $operator->user->update($updates);
            }
        });

        return back()->with('success', 'Operator berhasil diperbarui.');
    }

    public function operatorDestroy(Operator $operator): RedirectResponse
    {
        $operator->delete();

        return back()->with('success', 'Operator berhasil dihapus.');
    }

    public function customerProjectIndex(Request $request): View
    {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';
        $sort = in_array($sort, ['customer_name', 'project_name', 'is_active', 'notes'], true) ? $sort : 'customer_name';
        $perPage = min(100, max(10, (int) $request->integer('per_page', 20)));
        $customerProjects = CustomerProject::query()->orderBy($sort, $direction)->orderBy('id')->paginate($perPage)->withQueryString();

        return view('admin.master.customer-projects', [
            'customerProjects' => $customerProjects,
            'sort' => $sort,
            'direction' => $direction,
            'perPage' => $perPage,
        ]);
    }

    public function customerProjectStore(StoreCustomerProjectRequest $request): RedirectResponse
    {
        CustomerProject::create($request->validated());

        return back()->with('success', 'Customer / Project berhasil ditambahkan.');
    }

    public function customerProjectUpdate(UpdateCustomerProjectRequest $request, CustomerProject $customerProject): RedirectResponse
    {
        $customerProject->update($request->validated());

        return back()->with('success', 'Customer / Project berhasil diperbarui.');
    }

    public function customerProjectDestroy(CustomerProject $customerProject): RedirectResponse
    {
        if ($customerProject->workLogs()->exists()) {
            return back()->withErrors(['customer_project' => 'Customer / Project tidak dapat dihapus karena masih dipakai laporan.']);
        }
        $customerProject->delete();

        return back()->with('success', 'Customer / Project berhasil dihapus.');
    }
}
