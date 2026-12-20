<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\MaintenanceJob;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_profit_is_rent_minus_expenses_and_repair_costs_for_the_year(): void
    {
        $property = Property::factory()->create();
        $landlord = $property->user;
        $tenant = Tenant::factory()->create(['unit_id' => Unit::factory()->for($property)]);
        Payment::factory()->for($tenant)->create(['user_id' => $landlord->id, 'amount' => 900000, 'paid_on' => '2026-03-01']);
        Payment::factory()->for($tenant)->create(['user_id' => $landlord->id, 'amount' => 500000, 'paid_on' => '2025-12-31']);
        Expense::factory()->for($property)->create(['user_id' => $landlord->id, 'amount' => 100000, 'spent_on' => '2026-05-10']);
        MaintenanceJob::factory()->for($property)->create(['user_id' => $landlord->id, 'cost' => 50000, 'status' => 'done', 'reported_on' => '2026-06-01', 'done_on' => '2026-06-03']);
        Payment::factory()->create(['amount' => 777000, 'paid_on' => '2026-03-01']);

        $response = $this->actingAs($landlord)->get('/reports?year=2026')->assertOk();

        $this->assertSame(900000, $response->viewData('income'));
        $this->assertSame(100000, $response->viewData('expenses'));
        $this->assertSame(50000, $response->viewData('repairs'));
        $this->assertSame(750000, $response->viewData('profit'));
        $this->assertSame(900000, $response->viewData('months')[2]['income']);
    }

    public function test_the_report_can_be_narrowed_to_one_property(): void
    {
        $landlord = User::factory()->create();
        $first = Property::factory()->for($landlord)->create();
        $second = Property::factory()->for($landlord)->create();
        Expense::factory()->for($first)->create(['user_id' => $landlord->id, 'amount' => 10000, 'spent_on' => '2026-02-01']);
        Expense::factory()->for($second)->create(['user_id' => $landlord->id, 'amount' => 20000, 'spent_on' => '2026-02-01']);

        $response = $this->actingAs($landlord)->get('/reports?year=2026&property='.$second->id);

        $this->assertSame(20000, $response->viewData('expenses'));
    }

    public function test_an_expense_cannot_be_put_on_someone_elses_property(): void
    {
        $property = Property::factory()->create();

        $this->actingAs(User::factory()->create())->post('/expenses', [
            'property_id' => $property->id,
            'category' => 'water',
            'title' => 'Bill',
            'amount' => 1000,
            'spent_on' => '2026-01-01',
        ])->assertSessionHasErrors('property_id');

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_a_repair_marked_done_without_a_date_is_finished_today(): void
    {
        $this->travelTo('2026-12-20');
        $job = MaintenanceJob::factory()->create(['reported_on' => '2026-12-01']);

        $this->actingAs($job->property->user)->put(route('maintenance.update', $job), [
            'property_id' => $job->property_id,
            'title' => $job->title,
            'status' => 'done',
            'reported_on' => '2026-12-01',
            'cost' => 30000,
        ])->assertRedirect(route('maintenance.index'));

        $this->assertSame('2026-12-20', $job->fresh()->done_on->toDateString());
    }
}
