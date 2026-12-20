<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use App\Support\Ledger;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $year = (int) $request->query('year', now()->year);
        $propertyId = $request->integer('property') ?: null;
        $properties = $user->properties()->orderBy('name')->get();

        if ($propertyId && ! $properties->contains('id', $propertyId)) {
            $propertyId = null;
        }

        $from = CarbonImmutable::create($year, 1, 1);
        $to = $from->endOfYear();
        $ledger = new Ledger($user, $propertyId);

        return view('reports.index', [
            'year' => $year,
            'propertyId' => $propertyId,
            'properties' => $properties,
            'months' => $ledger->months($year),
            'income' => $ledger->income($from, $to),
            'expenses' => $ledger->expenses($from, $to),
            'repairs' => $ledger->repairs($from, $to),
            'profit' => $ledger->profit($from, $to),
            'perProperty' => $properties->map(function (Property $property) use ($user, $from, $to) {
                $ledger = new Ledger($user, $property->id);

                return [
                    'property' => $property,
                    'income' => $ledger->income($from, $to),
                    'spending' => $ledger->spending($from, $to),
                    'profit' => $ledger->profit($from, $to),
                ];
            }),
        ]);
    }
}
