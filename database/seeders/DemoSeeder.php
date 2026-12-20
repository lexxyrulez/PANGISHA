<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Two demo landlords for trying Pangisha. Dates are relative to today, so the
 * "paid", "due soon" and "overdue" examples stay correct whenever this runs.
 *
 * Demo sign in: 0700000001 / demo1234 (and 0700000002 / demo1234).
 */
class DemoSeeder extends Seeder
{
    private CarbonImmutable $today;

    public function run(): void
    {
        $this->today = CarbonImmutable::today();

        User::whereIn('phone', ['0700000001', '0700000002'])->get()->each->delete();

        $neema = User::create([
            'name' => 'Mama Neema',
            'phone' => '0700000001',
            'whatsapp' => '0700000001',
            'password' => 'demo1234',
        ]);

        $sinza = $this->property($neema, [
            'name' => 'Nyumba ya Sinza',
            'type' => 'rooms',
            'region' => 'Dar es Salaam',
            'district' => 'Ubungo',
            'ward' => 'Sinza',
            'street' => 'Kumekucha',
            'landmark' => 'Karibu na kituo cha daladala Kumekucha',
            'description' => "Nyumba tulivu yenye fensi na geti. Maji kila siku, LUKU ya kila mpangaji.\nQuiet compound with a fence and gate. Water every day, own LUKU meter for each tenant.",
        ]);
        $room1 = $this->unit($sinza, 'Chumba 1', 'master', 150000, 6, ['water', 'luku', 'fence', 'tiles']);
        $room2 = $this->unit($sinza, 'Chumba 2', 'master', 150000, 6, ['water', 'luku', 'fence', 'tiles']);
        $room3 = $this->unit($sinza, 'Chumba 3', 'room', 80000, 6, ['water', 'fence']);
        $this->unit($sinza, 'Chumba 4', 'master', 160000, 6, ['water', 'luku', 'fence', 'tiles', 'kitchen'],
            'Chumba kikubwa cha master chenye jiko dogo. Big self-contained room with a small kitchen.');

        $mbezi = $this->property($neema, [
            'name' => 'Mbezi Beach Apartments',
            'type' => 'apartments',
            'region' => 'Dar es Salaam',
            'district' => 'Kinondoni',
            'ward' => 'Mbezi Juu',
            'street' => 'Goba Road',
            'landmark' => 'Nyuma ya Shoppers Plaza',
            'description' => 'Apartments za kisasa, parking na mlinzi saa 24. Modern apartments with parking and a 24-hour guard.',
        ]);
        $a1 = $this->unit($mbezi, 'Apartment A1', 'apartment', 450000, 12, ['water', 'luku', 'parking', 'security', 'tiles', 'kitchen', 'tarmac'], null, 2);
        $this->unit($mbezi, 'Apartment A2', 'apartment', 500000, 12, ['water', 'luku', 'parking', 'security', 'tiles', 'kitchen', 'tarmac', 'ac'],
            'Vyumba 2 vya kulala, sebule, jiko na choo ndani. 2 bedrooms, sitting room, kitchen and an indoor toilet.', 2);

        $kariakoo = $this->property($neema, [
            'name' => 'Maduka ya Kariakoo',
            'type' => 'commercial',
            'region' => 'Dar es Salaam',
            'district' => 'Ilala',
            'ward' => 'Kariakoo',
            'street' => 'Mtaa wa Congo',
        ]);
        $shop1 = $this->unit($kariakoo, 'Duka 1', 'shop', 600000, 6, ['security', 'tarmac'], null, 0);
        $this->unit($kariakoo, 'Duka 2', 'shop', 550000, 6, ['security', 'tarmac'], 'Fremu nzuri barabarani. Shop frame facing the main street.', 0);

        // Paid well ahead.
        $this->tenant($room1, 'Juma Hamisi', '0713000111', 'Fundi umeme', $this->today->subMonths(2), [[6, 0]]);
        // Owes rent: paid 3 months, moved in 4 months and 10 days ago.
        $this->tenant($room2, 'Rehema Said', '0754000222', 'Mama lishe', $this->today->subMonths(4)->subDays(10), [[3, 0]]);
        // Rent due in a week.
        $this->tenant($room3, 'Baraka Mollel', '0688000333', 'Mwanafunzi (UDSM)', $this->today->addDays(7)->subMonths(9), [[6, 0], [3, 6]]);
        $this->tenant($a1, 'Dkt. Anna Mushi', '0715000444', 'Daktari', $this->today->subMonths(5), [[12, 0]], 450000);
        $this->tenant($shop1, 'Salim Electronics', '0777000555', 'Duka la simu', $this->today->subMonths(11), [[6, 0], [6, 6]], 600000);

        $year = $this->today->startOfYear();
        foreach ([
            [$sinza, null, 'water', 'Bili ya DAWASA', 45000, 2],
            [$sinza, null, 'security', 'Mlinzi wa usiku', 120000, 3],
            [$sinza, null, 'cleaning', 'Taka', 10000, 4],
            [$sinza, null, 'tax', 'Kodi ya majengo (TRA)', 50000, 5],
            [$mbezi, null, 'security', 'Kampuni ya ulinzi', 250000, 6],
            [$mbezi, null, 'electricity', 'Umeme wa taa za nje', 35000, 7],
            [$kariakoo, null, 'agent', 'Dalali kwa Duka 1', 300000, 1],
            [$kariakoo, null, 'tax', 'Kodi ya ardhi', 180000, 8],
        ] as [$property, $unit, $category, $title, $amount, $month]) {
            $date = $year->addMonths($month - 1)->addDays(9);
            if ($date->greaterThan($this->today)) {
                $date = $this->today;
            }
            $neema->expenses()->create([
                'property_id' => $property->id,
                'unit_id' => $unit?->id,
                'category' => $category,
                'title' => $title,
                'amount' => $amount,
                'spent_on' => $date,
            ]);
        }

        foreach ([
            [$sinza, $room2, 'Bomba la maji linavuja', 'Fundi Ally amesema atakuja Jumamosi.', 'pending', $this->today->subDays(2), null, null],
            [$sinza, null, 'Kupaka rangi geti', null, 'in_progress', $this->today->subDays(10), null, 90000],
            [$mbezi, $a1, 'Kubadilisha soketi za umeme', null, 'done', $this->today->subMonths(2), $this->today->subMonths(2)->addDays(3), 65000],
            [$kariakoo, $shop1, 'Kutengeneza shata (roller door)', null, 'done', $this->today->subMonths(4), $this->today->subMonths(4)->addDays(1), 150000],
        ] as [$property, $unit, $title, $details, $status, $reported, $done, $cost]) {
            $neema->maintenanceJobs()->create([
                'property_id' => $property->id,
                'unit_id' => $unit?->id,
                'title' => $title,
                'details' => $details,
                'status' => $status,
                'reported_on' => $reported,
                'done_on' => $done,
                'cost' => $cost,
            ]);
        }

        // A second landlord, so renters see places in other regions.
        $mzee = User::create([
            'name' => 'Mzee Kisanga',
            'phone' => '0700000002',
            'password' => 'demo1234',
        ]);

        $arusha = $this->property($mzee, [
            'name' => 'Nyumba ya Njiro',
            'type' => 'house',
            'region' => 'Arusha',
            'district' => 'Arusha Jiji',
            'ward' => 'Njiro',
            'street' => 'Block D',
            'landmark' => 'Karibu na PPF Njiro',
            'description' => 'Nyumba nzima yenye bustani, vyumba 3 vya kulala, master 1. Whole house with a garden, 3 bedrooms, 1 self-contained.',
        ]);
        $this->unit($arusha, 'Nyumba nzima', 'house', 700000, 6, ['water', 'luku', 'parking', 'fence', 'tiles', 'kitchen', 'garden'], null, 3);

        $mwanza = $this->property($mzee, [
            'name' => 'Vyumba vya Ilemela',
            'type' => 'rooms',
            'region' => 'Mwanza',
            'district' => 'Ilemela',
            'ward' => 'Buswelu',
            'landmark' => 'Dakika 5 kutoka barabara kuu',
        ]);
        $this->unit($mwanza, 'Chumba A', 'room', 50000, 3, ['water', 'fence']);
        $this->unit($mwanza, 'Chumba B', 'master', 90000, 3, ['water', 'luku', 'fence', 'tiles']);

        $dodoma = $this->property($mzee, [
            'name' => 'Ofisi za Area D',
            'type' => 'office',
            'region' => 'Dodoma',
            'district' => 'Dodoma Jiji',
            'ward' => 'Area D',
            'street' => 'Mtaa wa Uhindini',
        ]);
        $this->unit($dodoma, 'Ofisi 1', 'office', 400000, 6, ['water', 'luku', 'parking', 'internet', 'ac', 'tarmac'], null, 0);

        $mbeya = $this->property($mzee, [
            'name' => 'Nyumba ya Forest',
            'type' => 'house',
            'region' => 'Mbeya',
            'district' => 'Mbeya Jiji',
            'ward' => 'Forest',
        ]);
        $this->unit($mbeya, 'Nyumba ndogo', 'house', 250000, 6, ['water', 'luku', 'fence', 'garden'], null, 2);
    }

    /**
     * @param  array<string, string>  $attributes
     */
    private function property(User $owner, array $attributes): Property
    {
        return $owner->properties()->create($attributes);
    }

    /**
     * @param  list<string>  $features
     */
    private function unit(Property $property, string $name, string $type, int $rent, int $monthsUpfront, array $features, ?string $description = null, int $bedrooms = 1): Unit
    {
        return $property->units()->create([
            'name' => $name,
            'type' => $type,
            'bedrooms' => $bedrooms,
            'rent_amount' => $rent,
            'months_upfront' => $monthsUpfront,
            'features' => $features,
            'description' => $description,
            'is_listed' => true,
        ]);
    }

    /**
     * @param  list<array{0: int, 1: int}>  $payments  [months paid, months after moving in that it was paid]
     */
    private function tenant(Unit $unit, string $name, string $phone, string $occupation, CarbonImmutable $startsOn, array $payments, ?int $rent = null): Tenant
    {
        $owner = $unit->property->user;
        $rent ??= $unit->rent_amount;

        $tenant = $owner->tenants()->create([
            'unit_id' => $unit->id,
            'name' => $name,
            'phone' => $phone,
            'occupation' => $occupation,
            'starts_on' => $startsOn,
            'rent_amount' => $rent,
            'deposit' => $rent,
        ]);

        $methods = ['mpesa', 'cash', 'mixx', 'airtel', 'bank'];
        foreach ($payments as $index => [$months, $after]) {
            $owner->payments()->create([
                'tenant_id' => $tenant->id,
                'amount' => $months * $rent,
                'months' => $months,
                'paid_on' => $startsOn->addMonthsNoOverflow($after)->min($this->today),
                'method' => $methods[($tenant->id + $index) % count($methods)],
            ]);
        }

        return $tenant;
    }
}
