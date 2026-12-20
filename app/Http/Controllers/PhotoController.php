<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PhotoController extends Controller
{
    /**
     * Photos are public while the property has something on offer; otherwise only the landlord sees them.
     */
    public function show(Photo $photo): StreamedResponse
    {
        $property = $photo->property;
        $isOwner = auth()->id() === $property->user_id;
        $isOnOffer = Unit::query()->available()->where('property_id', $property->id)->exists();

        abort_unless($isOwner || $isOnOffer, 404);
        abort_unless(Storage::disk('local')->exists($photo->path), 404);

        return Storage::disk('local')->response($photo->path, null, [
            'Cache-Control' => ($isOnOffer ? 'public' : 'private').', max-age=604800',
        ]);
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $this->ensureOwns($photo->property);
        Storage::disk('local')->delete($photo->path);
        $photo->delete();

        return back()->with('status', __('Photo removed.'));
    }
}
