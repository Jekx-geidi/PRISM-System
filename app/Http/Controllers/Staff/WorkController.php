<?php

namespace App\Http\Controllers\Staff;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\CertificateRequest;
use App\Models\Resident;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS staff "Work": the queues for the signed-in role, counts only.
 */
class WorkController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $queues = [];

        if ($user->hasRole(Role::Secretary)) {
            $queues[] = ['key' => 'pending_residents', 'count' => Resident::query()->where('residency_status', Resident::PENDING)->count()];
            $queues[] = ['key' => 'certificates_submitted', 'count' => $this->countRequests(CertificateRequest::SUBMITTED)];
            $queues[] = ['key' => 'certificates_approved', 'count' => $this->countRequests(CertificateRequest::APPROVED)];
        }

        if ($user->hasRole(Role::Captain)) {
            $queues[] = ['key' => 'certificates_under_review', 'count' => $this->countRequests(CertificateRequest::UNDER_REVIEW)];
        }

        return Inertia::render('staff/work', ['queues' => $queues]);
    }

    private function countRequests(string $status): int
    {
        return CertificateRequest::query()->where('status', $status)->count();
    }
}
