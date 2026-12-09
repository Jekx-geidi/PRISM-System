<?php

namespace App\Http\Controllers;

use App\Models\CertificateRequest;
use App\Models\CertificateType;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS resident "Services": what the barangay offers online. Concerns join in M3.
 */
class ServicesController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('services/index', [
            'certificateTypes' => CertificateType::query()->where('active', true)->orderBy('name')
                ->get(['id', 'name', 'requirements_text']),
            'canRequest' => Gate::allows('create', CertificateRequest::class),
        ]);
    }
}
