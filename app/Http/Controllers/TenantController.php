<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $filter = in_array($request->query('show'), ['overdue', 'ended', 'all'], true) ? $request->query('show') : 'active';
        $search = trim((string) $request->query('q'));

        $tenants = $user->tenants()
            ->with(['payments', 'unit.property'])
            ->when($filter === 'ended', fn ($query) => $query->whereNotNull('ended_on'))
            ->when(in_array($filter, ['active', 'overdue'], true), fn ($query) => $query->whereNull('ended_on'))
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")))
            ->orderBy('name')
            ->get();

        if ($filter === 'overdue') {
            $tenants = $tenants->filter(fn (Tenant $tenant) => $tenant->rentStatus() === 'overdue')->values();
        }

        return view('tenants.index', ['tenants' => $tenants, 'filter' => $filter, 'search' => $search]);
    }

    public function create(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $vacantUnits = $user->units()->with('property')->whereDoesntHave('tenants', fn ($query) => $query->whereNull('ended_on'))->get()
            ->sortBy(fn (Unit $unit) => $unit->property->name.' '.$unit->name)->values();

        $chosen = $vacantUnits->firstWhere('id', (int) $request->query('unit'));

        return view('tenants.create', ['vacantUnits' => $vacantUnits, 'chosen' => $chosen]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            ...$this->rules(),
            'unit_id' => ['required', 'integer'],
            'first_months' => ['nullable', 'integer', 'between:1,36'],
            'first_amount' => ['nullable', 'required_with:first_months', 'integer', 'min:0'],
            'first_method' => ['nullable', Rule::in(array_keys(Payment::METHODS))],
        ]);

        $unit = $user->units()->whereKey($validated['unit_id'])->firstOrFail();
        abort_unless($unit->isVacant(), 422, __('Someone already lives in this unit.'));

        $tenant = DB::transaction(function () use ($user, $validated) {
            $tenant = $user->tenants()->create([
                ...collect($validated)->only(['unit_id', 'name', 'phone', 'id_number', 'occupation', 'starts_on', 'rent_amount', 'notes'])->all(),
                'deposit' => $validated['deposit'] ?? 0,
            ]);

            if (filled($validated['first_months'] ?? null)) {
                $user->payments()->create([
                    'tenant_id' => $tenant->id,
                    'amount' => $validated['first_amount'],
                    'months' => $validated['first_months'],
                    'paid_on' => $validated['starts_on'],
                    'method' => $validated['first_method'] ?? 'cash',
                ]);
            }

            return $tenant;
        });

        return redirect()->route('tenants.show', $tenant)->with('status', __(':name has moved in.', ['name' => $tenant->name]));
    }

    public function show(Tenant $tenant): View
    {
        $this->ensureOwns($tenant);
        $tenant->load(['payments', 'unit.property']);

        return view('tenants.show', ['tenant' => $tenant]);
    }

    public function edit(Tenant $tenant): View
    {
        $this->ensureOwns($tenant);

        return view('tenants.edit', ['tenant' => $tenant->load('unit.property')]);
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->ensureOwns($tenant);
        $validated = $request->validate($this->rules());
        $tenant->update([...$validated, 'deposit' => $validated['deposit'] ?? 0]);

        return redirect()->route('tenants.show', $tenant)->with('status', __('Saved.'));
    }

    /**
     * The tenant moves out: the unit becomes free (and visible to renters again if listed).
     */
    public function moveOut(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->ensureOwns($tenant);

        $validated = $request->validate([
            'ended_on' => ['required', 'date', 'after_or_equal:'.$tenant->starts_on->toDateString()],
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.show', $tenant)->with('status', __(':name has moved out. The unit is now free.', ['name' => $tenant->name]));
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $this->ensureOwns($tenant);
        $tenant->delete();

        return redirect()->route('tenants.index')->with('status', __('Tenant and their payments deleted.'));
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ]{9,15}$/'],
            'id_number' => ['nullable', 'string', 'max:40'],
            'occupation' => ['nullable', 'string', 'max:80'],
            'starts_on' => ['required', 'date'],
            'rent_amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'deposit' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
