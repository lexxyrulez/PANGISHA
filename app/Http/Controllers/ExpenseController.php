<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $year = (int) $request->query('year', now()->year);
        $propertyId = $request->integer('property') ?: null;

        $expenses = $user->expenses()
            ->with('property', 'unit')
            ->whereYear('spent_on', $year)
            ->when($propertyId, fn ($query) => $query->where('property_id', $propertyId))
            ->latest('spent_on')
            ->latest('id')
            ->get();

        return view('expenses.index', [
            'expenses' => $expenses,
            'year' => $year,
            'propertyId' => $propertyId,
            'properties' => $user->properties()->with('units')->orderBy('name')->get(),
            'byCategory' => $expenses->groupBy('category')->map->sum('amount')->sortDesc(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->expenses()->create($this->validated($request));

        return back()->with('status', __('Expense saved.'));
    }

    public function edit(Request $request, Expense $expense): View
    {
        $this->ensureOwns($expense);

        return view('expenses.edit', [
            'expense' => $expense,
            'properties' => $request->user()->properties()->with('units')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $this->ensureOwns($expense);
        $expense->update($this->validated($request));

        return redirect()->route('expenses.index')->with('status', __('Saved.'));
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->ensureOwns($expense);
        $expense->delete();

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
            'category' => ['required', Rule::in(array_keys(Expense::CATEGORIES))],
            'title' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'spent_on' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        return [...$validated, 'unit_id' => $this->unitInProperty($validated['unit_id'] ?? null, $validated['property_id'])];
    }
}
