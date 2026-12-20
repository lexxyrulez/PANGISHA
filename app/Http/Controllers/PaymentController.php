<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);

        $payments = $request->user()->payments()
            ->with('tenant.unit.property')
            ->whereYear('paid_on', $year)
            ->latest('paid_on')
            ->latest('id')
            ->get();

        return view('payments.index', ['payments' => $payments, 'year' => $year]);
    }

    public function store(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->ensureOwns($tenant);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'months' => ['required', 'integer', 'between:1,36'],
            'paid_on' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'reference' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = $request->user()->payments()->create([...$validated, 'tenant_id' => $tenant->id]);

        return redirect()->route('tenants.show', $tenant)
            ->with('status', __('Payment saved. Rent is now paid until :date.', ['date' => $tenant->fresh()->paidUntil()->format('d/m/Y')]))
            ->with('receipt', $payment->id);
    }

    public function receipt(Payment $payment): View
    {
        $this->ensureOwns($payment);
        $payment->load('tenant.unit.property', 'user');

        return view('payments.receipt', ['payment' => $payment, 'period' => $payment->period()]);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $this->ensureOwns($payment);
        $tenant = $payment->tenant;
        $payment->delete();

        return redirect()->route('tenants.show', $tenant)->with('status', __('Payment deleted.'));
    }
}
