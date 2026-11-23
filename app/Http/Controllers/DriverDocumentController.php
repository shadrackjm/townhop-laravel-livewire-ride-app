<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Documents are private files: they are never in the public folder, and only their owner can open them
class DriverDocumentController extends Controller
{
    public function __invoke(Request $request, string $document): StreamedResponse
    {
        $profile = $request->user()->driverProfile;

        $path = match ($document) {
            'license' => $profile?->license_path,
            'car-photo' => $profile?->car_photo_path,
            default => null,
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
