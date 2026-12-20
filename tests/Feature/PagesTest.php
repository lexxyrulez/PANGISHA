<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\MaintenanceJob;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Every landlord page opens with the demo data, in both languages.
 */
class PagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function locales(): array
    {
        return ['swahili' => ['sw'], 'english' => ['en']];
    }

    #[DataProvider('locales')]
    public function test_every_page_opens_with_the_demo_data(string $locale): void
    {
        $this->seed(DemoSeeder::class);
        $landlord = User::where('phone', '0700000001')->sole();
        $property = $landlord->properties()->first();
        $unit = $property->units()->first();
        $tenant = $landlord->tenants()->first();

        $pages = [
            route('dashboard'),
            route('properties.index'),
            route('properties.create'),
            route('properties.show', $property),
            route('properties.edit', $property),
            route('units.create', $property),
            route('units.edit', $unit),
            route('tenants.index'),
            route('tenants.index', ['show' => 'overdue']),
            route('tenants.create'),
            route('tenants.show', $tenant),
            route('tenants.edit', $tenant),
            route('payments.index'),
            route('payments.receipt', Payment::where('user_id', $landlord->id)->first()),
            route('expenses.index'),
            route('expenses.edit', Expense::where('user_id', $landlord->id)->first()),
            route('maintenance.index'),
            route('maintenance.edit', MaintenanceJob::where('user_id', $landlord->id)->first()),
            route('reports.index'),
            route('account.edit'),
            route('home'),
            route('listings.show', $landlord->units()->available()->first()),
        ];

        foreach ($pages as $page) {
            $this->actingAs($landlord)->withSession(['locale' => $locale])->get($page)->assertOk();
        }
    }

    public function test_a_new_landlord_sees_the_getting_started_steps(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['locale' => 'en'])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Add my first property');
    }

    public function test_the_demo_has_a_tenant_who_owes_rent_and_one_due_soon(): void
    {
        $this->seed(DemoSeeder::class);
        $statuses = Tenant::all()->map->rentStatus();

        $this->assertContains('overdue', $statuses);
        $this->assertContains('due_soon', $statuses);
        $this->assertContains('paid', $statuses);
    }

    public function test_the_demo_can_be_seeded_again_without_duplicates(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(2, User::count());
    }
}
