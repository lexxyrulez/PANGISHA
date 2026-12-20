<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceJob;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceJobController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $status = array_key_exists((string) $request->query('status'), MaintenanceJob::STATUSES) ? $request->query('status') : null;

        return view('maintenance.index', [
            'jobs' => $user->maintenanceJobs()
                ->with('property', 'unit')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->orderByRaw("case status when 'pending' then 0 when 'in_progress' then 1 else 2 end")
                ->latest('reported_on')
                ->get(),
            'status' => $status,
            'properties' => $user->properties()->with('units')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->maintenanceJobs()->create($this->validated($request));

        return back()->with('status', __('Repair job saved.'));
    }

    public function edit(Request $request, MaintenanceJob $maintenanceJob): View
    {
        $this->ensureOwns($maintenanceJob);

        return view('maintenance.edit', [
            'job' => $maintenanceJob,
            'properties' => $request->user()->properties()->with('units')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, MaintenanceJob $maintenanceJob): RedirectResponse
    {
        $this->ensureOwns($maintenanceJob);
        $maintenanceJob->update($this->validated($request));

        return redirect()->route('maintenance.index')->with('status', __('Saved.'));
    }

    public function destroy(MaintenanceJob $maintenanceJob): RedirectResponse
    {
        $this->ensureOwns($maintenanceJob);
        $maintenanceJob->delete();

        return back()->with('status', __('Deleted.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'property_id' => ['required', 'integer', Rule::exists('properties', 'id')->where('user_id', $request->user()->id)],
            'unit_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:120'],
            'details' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(MaintenanceJob::STATUSES))],
            'reported_on' => ['required', 'date'],
            'done_on' => ['nullable', 'date', 'after_or_equal:reported_on'],
            'cost' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ]);

        if ($validated['status'] === 'done' && empty($validated['done_on'])) {
            $validated['done_on'] = today()->toDateString();
        }

        return [...$validated, 'unit_id' => $this->unitInProperty($validated['unit_id'] ?? null, $validated['property_id'])];
    }
}
