<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PlacesAndLanguageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_ward_suggestions_come_from_properties_in_the_same_district(): void
    {
        Property::factory()->create(['region' => 'Dar es Salaam', 'district' => 'Ubungo', 'ward' => 'Sinza']);
        Property::factory()->create(['region' => 'Dar es Salaam', 'district' => 'Ubungo', 'ward' => 'Mabibo']);
        Property::factory()->create(['region' => 'Dar es Salaam', 'district' => 'Ubungo', 'ward' => 'Sinza']);
        Property::factory()->create(['region' => 'Arusha', 'district' => 'Arusha Jiji', 'ward' => 'Njiro']);

        $this->getJson('/places?field=ward&region=Dar+es+Salaam&district=Ubungo')
            ->assertOk()
            ->assertExactJson(['Mabibo', 'Sinza']);
    }

    public function test_only_ward_and_street_can_be_suggested(): void
    {
        $this->getJson('/places?field=phone')->assertUnprocessable();
    }

    public function test_the_site_is_in_swahili_until_the_visitor_switches_to_english(): void
    {
        $this->get('/')->assertSee('<html lang="sw">', false);

        $this->from('/')->get('/lang/en')->assertRedirect('/')->assertCookie('locale', 'en');
        $this->get('/')->assertSee('<html lang="en">', false);
    }

    public function test_an_unknown_language_is_not_found(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }
}
