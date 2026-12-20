<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_renters_see_only_empty_units_that_the_owner_advertises(): void
    {
        Unit::factory()->create(['name' => 'Empty Advertised']);
        Unit::factory()->unlisted()->create(['name' => 'Empty Hidden']);
        Tenant::factory()->create(['unit_id' => Unit::factory()->create(['name' => 'Someone Lives Here'])]);
        Tenant::factory()->movedOut()->create(['unit_id' => Unit::factory()->create(['name' => 'Tenant Left'])]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Empty Advertised')
            ->assertSee('Tenant Left')
            ->assertDontSee('Empty Hidden')
            ->assertDontSee('Someone Lives Here');
    }

    public function test_renters_filter_by_region_district_type_price_and_place(): void
    {
        $arusha = Property::factory()->create(['region' => 'Arusha', 'district' => 'Arusha Jiji', 'ward' => 'Njiro']);
        $dar = Property::factory()->create(['region' => 'Dar es Salaam', 'district' => 'Ubungo', 'ward' => 'Sinza']);
        Unit::factory()->for($arusha)->create(['name' => 'Njiro House', 'type' => 'house', 'rent_amount' => 700000]);
        Unit::factory()->for($dar)->create(['name' => 'Sinza Room', 'type' => 'room', 'rent_amount' => 80000]);

        $this->get('/?region=Arusha')->assertSee('Njiro House')->assertDontSee('Sinza Room');
        $this->get('/?region=Dar+es+Salaam&district=Ubungo')->assertSee('Sinza Room')->assertDontSee('Njiro House');
        $this->get('/?type=house')->assertSee('Njiro House')->assertDontSee('Sinza Room');
        $this->get('/?max=100000')->assertSee('Sinza Room')->assertDontSee('Njiro House');
        $this->get('/?q=njiro')->assertSee('Njiro House')->assertDontSee('Sinza Room');
    }

    public function test_a_listing_shows_the_owner_contacts_and_counts_the_visit(): void
    {
        $owner = User::factory()->create(['name' => 'Mzee Kisanga', 'phone' => '0754123456']);
        $unit = Unit::factory()->for(Property::factory()->for($owner))->create();

        $this->get(route('listings.show', $unit))
            ->assertOk()
            ->assertSee('Mzee Kisanga')
            ->assertSee('tel:0754123456', false)
            ->assertSee('https://wa.me/255754123456', false);

        $this->assertSame(1, $unit->fresh()->views);
    }

    public function test_an_occupied_unit_is_not_public_but_its_owner_can_preview_it(): void
    {
        $tenant = Tenant::factory()->create();

        $this->get(route('listings.show', $tenant->unit))->assertNotFound();
        $this->actingAs($tenant->user)->get(route('listings.show', $tenant->unit))->assertOk();

        $this->assertSame(0, $tenant->unit->fresh()->views);
    }
}
