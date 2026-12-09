<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS /profile: the signed-in resident's own registry summary. Never accepts a resident ID.
 */
class MyProfileController extends Controller
{
    public function show(Request $request): Response
    {
        $resident = $request->user()->resident()->with('household:id,reference,purok')->first();

        return Inertia::render('profile/show', [
            'resident' => $resident === null ? null : [
                'reference' => $resident->reference,
                'given_name' => $resident->given_name,
                'family_name' => $resident->family_name,
                'birth_date' => $resident->birth_date?->toDateString(),
                'residency_status' => $resident->residency_status,
                'household' => $resident->household?->only(['reference', 'purok']),
            ],
        ]);
    }
}
