<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Resident;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS /home: verification banner, services, requests, announcements; staff work summary.
 */
class HomeController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $resident = $user->resident()->first(['id', 'reference', 'residency_status']);

        return Inertia::render('home', [
            'resident' => $resident?->only(['reference', 'residency_status']),
            'work' => [
                'pendingResidents' => $user->hasRole(Role::Secretary)
                    ? Resident::query()->where('residency_status', Resident::PENDING)->count()
                    : null,
            ],
        ]);
    }
}
