<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use App\Support\Ledger;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $today = CarbonImmutable::today();
        $ledger = new Ledger($user);

        $tenants = $user->tenants()->whereNull('ended_on')->with(['payments', 'unit.property'])->get();
        $unitCount = $user->units()->count();

        return view('dashboard', [
            'propertyCount' => $user->properties()->count(),
            'unitCount' => $unitCount,
            'occupied' => $tenants->pluck('unit_id')->unique()->count(),
            'incomeThisMonth' => $ledger->income($today->startOfMonth(), $today->endOfMonth()),
            'spendingThisMonth' => $ledger->spending($today->startOfMonth(), $today->endOfMonth()),
            'profitThisYear' => $ledger->profit($today->startOfYear(), $today->endOfYear()),
            'overdue' => $tenants->filter(fn (Tenant $tenant) => $tenant->rentStatus() === 'overdue')
                ->sortByDesc(fn (Tenant $tenant) => $tenant->amountOwed())->values(),
            'dueSoon' => $tenants->filter(fn (Tenant $tenant) => $tenant->rentStatus() === 'due_soon')
                ->sortBy(fn (Tenant $tenant) => $tenant->nextDueOn()->timestamp)->values(),
            'recentPayments' => $user->payments()->with('tenant.unit.property')->latest('paid_on')->latest('id')->limit(6)->get(),
            'openJobs' => $user->maintenanceJobs()->where('status', '!=', 'done')->with('property', 'unit')->latest('reported_on')->limit(5)->get(),
        ]);
    }
}
