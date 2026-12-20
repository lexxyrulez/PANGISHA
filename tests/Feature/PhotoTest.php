<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function photoOf(Property $property): Photo
    {
        $path = UploadedFile::fake()->image('room.jpg')->store('photos/'.$property->user_id, 'local');

        return $property->photos()->create(['path' => $path]);
    }

    public function test_photos_of_a_property_with_an_advertised_empty_unit_are_public(): void
    {
        Storage::fake('local');
        $unit = Unit::factory()->create();
        $photo = $this->photoOf($unit->property);

        $this->get(route('photos.show', $photo))->assertOk();
    }

    public function test_photos_of_a_fully_occupied_property_are_only_for_its_owner(): void
    {
        Storage::fake('local');
        $tenant = Tenant::factory()->create();
        $photo = $this->photoOf($tenant->unit->property);

        $this->get(route('photos.show', $photo))->assertNotFound();
        $this->actingAs(User::factory()->create())->get(route('photos.show', $photo))->assertNotFound();
        $this->actingAs($tenant->user)->get(route('photos.show', $photo))->assertOk();
    }

    public function test_only_the_owner_can_delete_a_photo(): void
    {
        Storage::fake('local');
        $unit = Unit::factory()->create();
        $photo = $this->photoOf($unit->property);

        $this->actingAs(User::factory()->create())->delete(route('photos.destroy', $photo))->assertNotFound();
        $this->actingAs($unit->property->user)->delete(route('photos.destroy', $photo))->assertRedirect();

        $this->assertModelMissing($photo);
        Storage::disk('local')->assertMissing($photo->path);
    }
}
