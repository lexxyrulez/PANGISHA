<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Tenant;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RentStatusTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function tenantWhoPaid(int $months, string $startsOn = '2026-01-15', int $rent = 100000): Tenant
    {
        $tenant = Tenant::factory()->create(['starts_on' => $startsOn, 'rent_amount' => $rent]);
        Payment::factory()->for($tenant)->create(['user_id' => $tenant->user_id, 'months' => $months, 'amount' => $months * $rent, 'paid_on' => $startsOn]);

        return $tenant->fresh();
    }

    public function test_paid_months_give_the_paid_until_and_next_due_dates(): void
    {
        $tenant = $this->tenantWhoPaid(6);

        $this->assertSame('2026-07-14', $tenant->paidUntil()->toDateString());
        $this->assertSame('2026-07-15', $tenant->nextDueOn()->toDateString());
    }

    public function test_moving_in_at_the_end_of_a_month_does_not_skip_february(): void
    {
        $tenant = $this->tenantWhoPaid(1, '2026-01-31');

        $this->assertSame('2026-02-27', $tenant->paidUntil()->toDateString());
    }

    public function test_a_tenant_is_paid_while_the_next_due_date_is_more_than_two_weeks_away(): void
    {
        $tenant = $this->tenantWhoPaid(6);

        $this->assertSame('paid', $tenant->rentStatus(CarbonImmutable::parse('2026-06-30')));
        $this->assertSame(0, $tenant->amountOwed(CarbonImmutable::parse('2026-06-30')));
    }

    public function test_rent_is_due_soon_within_two_weeks_of_the_due_date(): void
    {
        $tenant = $this->tenantWhoPaid(6);

        $this->assertSame('due_soon', $tenant->rentStatus(CarbonImmutable::parse('2026-07-01')));
        $this->assertSame('due_soon', $tenant->rentStatus(CarbonImmutable::parse('2026-07-14')));
    }

    public function test_on_the_due_date_one_month_is_owed_and_each_new_month_adds_another(): void
    {
        $tenant = $this->tenantWhoPaid(6);

        $this->assertSame('overdue', $tenant->rentStatus(CarbonImmutable::parse('2026-07-15')));
        $this->assertSame(1, $tenant->monthsOwed(CarbonImmutable::parse('2026-07-15')));
        $this->assertSame(1, $tenant->monthsOwed(CarbonImmutable::parse('2026-08-14')));
        $this->assertSame(2, $tenant->monthsOwed(CarbonImmutable::parse('2026-08-15')));
        $this->assertSame(200000, $tenant->amountOwed(CarbonImmutable::parse('2026-08-15')));
    }

    public function test_a_tenant_who_has_not_paid_anything_owes_from_the_day_they_moved_in(): void
    {
        $tenant = Tenant::factory()->create(['starts_on' => '2026-03-01', 'rent_amount' => 80000]);

        $this->assertSame(1, $tenant->monthsOwed(CarbonImmutable::parse('2026-03-01')));
    }

    public function test_a_tenant_who_moved_out_owes_nothing_and_shows_as_ended(): void
    {
        $tenant = Tenant::factory()->movedOut()->create(['starts_on' => '2026-01-01']);

        $this->assertSame('ended', $tenant->rentStatus(CarbonImmutable::parse('2026-12-01')));
        $this->assertSame(0, $tenant->amountOwed(CarbonImmutable::parse('2026-12-01')));
    }

    public function test_a_receipt_covers_the_months_after_the_earlier_payments(): void
    {
        $tenant = $this->tenantWhoPaid(3);
        $second = Payment::factory()->for($tenant)->create(['user_id' => $tenant->user_id, 'months' => 2, 'paid_on' => '2026-04-10']);

        [$from, $to] = $second->period();

        $this->assertSame('2026-04-15', $from->toDateString());
        $this->assertSame('2026-06-14', $to->toDateString());
    }
}
