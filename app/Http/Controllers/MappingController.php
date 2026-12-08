<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MappingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $address = (string) ($user->address ?? '');
        $coords = [9.7857, 125.4965];

        if (preg_match('/Coords:\s*(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/i', $address,$matches)) {
            $lat = (float)$matches[1];
            $lng = (float)$matches[2];
            if ($lat >= -90 && $lat <= 90 &&$lng >= -180 && $lng <= 180) {$coords = [$lat,$lng];
            }
        }

        return view('mapping', [
            'residentCoords' => $coords,
            'residentAddress' => $address !== '' ?$address : 'Barangay Taft Gymnasium',
            'residentName' => $user->name ?? 'Resident',
        ]);
    }
}