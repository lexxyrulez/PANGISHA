<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_tenant_moves_in_with_the_rent_paid_up_front(): void
    {
        $unit = Unit::factory()->create(['rent_amount' => 150000]);
        $landlord = $unit->property->user;

        $response = $this->actingAs($landlord)->post('/tenants', [
            'unit_id' => $unit->id,
            'name' => 'Juma Hamisi',
            'phone' => '0713 000 111',
            'starts_on' => '2026-11-01',
            'rent_amount' => 150000,
            'first_months' => 6,
            'first_amount' => 900000,
            'first_method' => 'mpesa',
        ]);

        $tenant = Tenant::sole();
        $response->assertRedirect(route('tenants.show', $tenant));
        $this->assertSame($landlord->id, $tenant->user_id);
        $this->assertSame(0, $tenant->deposit);
        $this->assertDatabaseHas('payments', ['tenant_id' => $tenant->id, 'user_id' => $landlord->id, 'months' => 6, 'amount' => 900000, 'method' => 'mpesa']);
        $this->assertSame('2027-04-30', $tenant->paidUntil()->toDateString());
    }

    public function test_a_tenant_can_move_in_without_paying_yet(): void
    {
        $unit = Unit::factory()->create();

        $this->actingAs($unit->property->user)->post('/tenants', [
            'unit_id' => $unit->id,
            'name' => 'Rehema',
            'phone' => '0754000222',
            'starts_on' => '2026-12-01',
            'rent_amount' => 150000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('tenants', 1);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_a_unit_that_already_has_a_tenant_cannot_get_a_second_one(): void
    {
        $tenant = Tenant::factory()->create();

        $this->actingAs($tenant->user)->post('/tenants', [
            'unit_id' => $tenant->unit_id,
            'name' => 'Another',
            'phone' => '0754000222',
            'starts_on' => '2026-12-01',
            'rent_amount' => 150000,
        ])->assertStatus(422);

        $this->assertDatabaseCount('tenants', 1);
    }

    public function test_a_landlord_cannot_put_a_tenant_in_someone_elses_unit(): void
    {
        $unit = Unit::factory()->create();

        $this->actingAs(User::factory()->create())->post('/tenants', [
            'unit_id' => $unit->id,
            'name' => 'Intruder',
            'phone' => '0754000222',
            'starts_on' => '2026-12-01',
            'rent_amount' => 150000,
        ])->assertNotFound();

        $this->assertDatabaseCount('tenants', 0);
    }

    public function test_recording_rent_moves_the_paid_until_date_forward(): void
    {
        $tenant = Tenant::factory()->create(['starts_on' => '2026-10-01', 'rent_amount' => 100000]);

        $this->actingAs($tenant->user)->post(route('payments.store', $tenant), [
            'amount' => 300000,
            'months' => 3,
            'paid_on' => '2026-10-01',
            'method' => 'cash',
        ])->assertRedirect(route('tenants.show', $tenant));

        $payment = Payment::sole();
        $this->assertSame('2026-12-31', $tenant->fresh()->paidUntil()->toDateString());
        $this->assertSame($payment->id, session('receipt'));
    }

    public function test_rent_cannot_be_recorded_as_paid_in_the_future(): void
    {
        $this->travelTo('2026-12-20');
        $tenant = Tenant::factory()->create();

        $this->actingAs($tenant->user)->post(route('payments.store', $tenant), [
            'amount' => 150000,
            'months' => 1,
            'paid_on' => '2026-12-21',
            'method' => 'cash',
        ])->assertSessionHasErrors('paid_on');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_another_landlord_cannot_see_or_pay_for_a_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $payment = Payment::factory()->for($tenant)->create(['user_id' => $tenant->user_id]);
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('tenants.show', $tenant))->assertNotFound();
        $this->actingAs($stranger)->get(route('payments.receipt', $payment))->assertNotFound();
        $this->actingAs($stranger)->post(route('payments.store', $tenant), ['amount' => 1, 'months' => 1, 'paid_on' => '2026-01-01', 'method' => 'cash'])->assertNotFound();

        $this->assertDatabaseCount('payments', 1);
    }

    public function test_moving_out_frees_the_unit_and_keeps_the_payment_records(): void
    {
        $tenant = Tenant::factory()->create(['starts_on' => '2026-01-01']);
        Payment::factory()->for($tenant)->create(['user_id' => $tenant->user_id]);

        $this->actingAs($tenant->user)->patch(route('tenants.move-out', $tenant), ['ended_on' => '2026-12-01'])
            ->assertRedirect(route('tenants.show', $tenant));

        $this->assertTrue($tenant->unit->fresh()->isVacant());
        $this->assertSame('2026-12-01', $tenant->fresh()->ended_on->toDateString());
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_the_tenants_list_can_show_only_those_who_owe_rent(): void
    {
        $this->travelTo('2026-12-20');
        $owes = Tenant::factory()->create(['name' => 'Owes Money', 'starts_on' => '2026-10-01']);
        $paid = Tenant::factory()->create(['name' => 'Paid Up', 'starts_on' => '2026-12-01', 'user_id' => $owes->user_id,
            'unit_id' => Unit::factory()->for($owes->unit->property)]);
        Payment::factory()->for($paid)->create(['user_id' => $owes->user_id, 'months' => 6]);

        $this->actingAs($owes->user)->get('/tenants?show=overdue')
            ->assertOk()
            ->assertSee('Owes Money')
            ->assertDontSee('Paid Up');
    }
}
