<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_landlord_adds_a_property_with_its_location_and_photos(): void
    {
        Storage::fake('local');
        $landlord = User::factory()->create();

        $response = $this->actingAs($landlord)->post('/properties', [
            'name' => 'Nyumba ya Njiro',
            'type' => 'house',
            'region' => 'Arusha',
            'district' => 'Arusha Jiji',
            'ward' => 'Njiro',
            'street' => 'Block D',
            'photos' => [UploadedFile::fake()->image('gate.jpg')],
        ]);

        $property = Property::sole();
        $response->assertRedirect(route('units.create', $property));
        $this->assertSame($landlord->id, $property->user_id);
        $this->assertSame('Block D, Njiro, Arusha Jiji, Arusha', $property->location());
        Storage::disk('local')->assertExists($property->photos()->sole()->path);
    }

    public function test_the_district_must_be_in_the_chosen_region(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['locale' => 'en'])->post('/properties', [
            'name' => 'Wrong place',
            'type' => 'house',
            'region' => 'Arusha',
            'district' => 'Kinondoni',
        ])->assertSessionHasErrors(['district' => 'Choose a district in Arusha.']);

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_the_region_must_be_a_tanzanian_region(): void
    {
        $this->actingAs(User::factory()->create())->post('/properties', [
            'name' => 'Nowhere',
            'type' => 'house',
            'region' => 'Nairobi',
            'district' => 'Westlands',
        ])->assertSessionHasErrors('region');
    }

    public function test_a_unit_is_added_and_its_listing_switch_is_saved(): void
    {
        $property = Property::factory()->create();

        $this->actingAs($property->user)->post(route('units.store', $property), [
            'name' => 'Chumba 1',
            'type' => 'master',
            'bedrooms' => 1,
            'rent_amount' => 150000,
            'months_upfront' => 6,
            'features' => ['water', 'luku'],
            'is_listed' => '0',
            'after' => 'another',
        ])->assertRedirect(route('units.create', $property));

        $unit = Unit::sole();
        $this->assertFalse($unit->is_listed);
        $this->assertSame(['water', 'luku'], $unit->features);
    }

    public function test_another_landlord_cannot_open_change_or_delete_a_property(): void
    {
        $property = Property::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('properties.show', $property))->assertNotFound();
        $this->actingAs($stranger)->put(route('properties.update', $property), ['name' => 'Mine', 'type' => 'house', 'region' => 'Arusha', 'district' => 'Meru'])->assertNotFound();
        $this->actingAs($stranger)->delete(route('properties.destroy', $property))->assertNotFound();
        $this->actingAs($stranger)->post(route('units.store', $property), [])->assertNotFound();

        $this->assertModelExists($property);
    }

    public function test_deleting_a_property_removes_its_photo_files(): void
    {
        Storage::fake('local');
        $property = Property::factory()->create();
        $path = UploadedFile::fake()->image('a.jpg')->store('photos/'.$property->user_id, 'local');
        $property->photos()->create(['path' => $path]);

        $this->actingAs($property->user)->delete(route('properties.destroy', $property))->assertRedirect(route('properties.index'));

        $this->assertModelMissing($property);
        Storage::disk('local')->assertMissing($path);
    }
}
