<?php

namespace App\Support;

use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * Money in (rent) and money out (expenses and repair costs) for a landlord,
 * optionally for one property, so profit can be shown for any period.
 */
class Ledger
{
    public function __construct(private User $user, private ?int $propertyId = null) {}

    public function income(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return (int) $this->user->payments()
            ->whereBetween('paid_on', [$from->toDateString(), $to->toDateString()])
            ->when($this->propertyId, fn ($query) => $query->whereHas('tenant.unit', fn ($unit) => $unit->where('property_id', $this->propertyId)))
            ->sum('amount');
    }

    public function expenses(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return (int) $this->user->expenses()
            ->whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])
            ->when($this->propertyId, fn ($query) => $query->where('property_id', $this->propertyId))
            ->sum('amount');
    }

    /**
     * Repair costs count on the day the job was finished, or reported if not finished yet.
     */
    public function repairs(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return (int) $this->user->maintenanceJobs()
            ->whereNotNull('cost')
            ->whereRaw('coalesce(done_on, reported_on) between ? and ?', [$from->toDateString(), $to->toDateString()])
            ->when($this->propertyId, fn ($query) => $query->where('property_id', $this->propertyId))
            ->sum('cost');
    }

    public function spending(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return $this->expenses($from, $to) + $this->repairs($from, $to);
    }

    public function profit(CarbonImmutable $from, CarbonImmutable $to): int
    {
        return $this->income($from, $to) - $this->spending($from, $to);
    }

    /**
     * Income, spending and profit for each month of a year.
     *
     * @return list<array{month: CarbonImmutable, income: int, spending: int, profit: int}>
     */
    public function months(int $year): array
    {
        $months = [];

        for ($month = 1; $month <= 12; $month++) {
            $start = CarbonImmutable::create($year, $month, 1);
            $end = $start->endOfMonth();
            $income = $this->income($start, $end);
            $spending = $this->spending($start, $end);
            $months[] = ['month' => $start, 'income' => $income, 'spending' => $spending, 'profit' => $income - $spending];
        }

        return $months;
    }
}
