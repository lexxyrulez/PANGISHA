<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Ledger;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        return view('properties.index', [
            'properties' => $request->user()->properties()
                ->with(['units.currentTenant', 'photos'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('properties.form', ['property' => new Property(['type' => 'house'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $property = $request->user()->properties()->create($this->validated($request));
        $this->savePhotos($request, $property);

        return redirect()->route('units.create', $property)
            ->with('status', __('Property saved. Now add the rooms or houses you rent out in it.'));
    }

    public function show(Request $request, Property $property): View
    {
        $this->ensureOwns($property);
        $property->load(['units.currentTenant.payments', 'units.photos', 'photos']);
        $today = CarbonImmutable::today();
        $ledger = new Ledger($request->user(), $property->id);

        return view('properties.show', [
            'property' => $property,
            'incomeThisYear' => $ledger->income($today->startOfYear(), $today->endOfYear()),
            'spendingThisYear' => $ledger->spending($today->startOfYear(), $today->endOfYear()),
            'expenses' => $property->expenses()->latest('spent_on')->limit(5)->get(),
            'jobs' => $property->maintenanceJobs()->with('unit')->latest('reported_on')->limit(5)->get(),
        ]);
    }

    public function edit(Property $property): View
    {
        $this->ensureOwns($property);

        return view('properties.form', ['property' => $property->load('photos')]);
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->ensureOwns($property);
        $property->update($this->validated($request));
        $this->savePhotos($request, $property);

        return redirect()->route('properties.show', $property)->with('status', __('Saved.'));
    }

    public function destroy(Property $property): RedirectResponse
    {
        $this->ensureOwns($property);
        Storage::disk('local')->delete($property->photos()->pluck('path')->all());
        $property->delete();

        return redirect()->route('properties.index')->with('status', __('Property deleted.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(Property::TYPES))],
            'region' => ['required', Rule::in(array_keys(Property::regions()))],
            'district' => ['required', 'string', 'max:60'],
            'ward' => ['nullable', 'string', 'max:80'],
            'street' => ['nullable', 'string', 'max:120'],
            'landmark' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
            'photos' => ['nullable', 'array', 'max:12'],
            'photos.*' => ['image', 'max:10240'],
        ]);

        $request->validate([
            'district' => [Rule::in(Property::regions()[$validated['region']])],
        ], ['district.in' => __('Choose a district in :region.', ['region' => $validated['region']])]);

        unset($validated['photos']);

        return $validated;
    }
}
