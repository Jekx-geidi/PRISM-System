<?php

namespace App\Http\Controllers;

use App\Actions\Certificates\CertificateWorkflow;
use App\Http\Requests\Certificates\ResubmitCertificateRequest;
use App\Http\Requests\Certificates\StoreCertificateRequest;
use App\Models\AuditEvent;
use App\Models\CertificateRequest;
use App\Models\CertificateType;
use App\Support\Idempotency;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS /certificates: the signed-in resident's own requests. Resident identity always comes from
 * the session, never from the payload.
 */
class CertificateRequestController extends Controller
{
    public function index(Request $request): Response
    {
        $resident = $request->user()->resident;

        $requests = CertificateRequest::query()
            ->where('resident_id', $resident?->id)
            ->with('type:id,name')
            ->latest()
            ->paginate(20)
            ->through(fn (CertificateRequest $r) => [
                'id' => $r->id,
                'reference' => $r->reference,
                'type' => $r->type->name,
                'status' => $r->status,
                'created_at' => $r->created_at?->toIso8601String(),
            ]);

        return Inertia::render('certificates/index', [
            'requests' => $requests,
            'canRequest' => Gate::allows('create', CertificateRequest::class),
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', CertificateRequest::class);

        $types = CertificateType::query()->where('active', true)->orderBy('name')
            ->get(['id', 'name', 'requirements_text']);
        $selected = $request->query('type');

        return Inertia::render('certificates/create', [
            'types' => $types,
            'selectedType' => is_string($selected) && $types->contains('id', $selected) ? $selected : null,
        ]);
    }

    public function store(StoreCertificateRequest $request, CertificateWorkflow $workflow): RedirectResponse
    {
        $user = $request->user();
        /** @var array{certificate_type_id: string, purpose: string} $data */
        $data = $request->validated();

        $id = Idempotency::run($user, 'certificates.store', $request->header(Idempotency::HEADER), $data,
            fn () => $workflow->submit($user->resident, $data['certificate_type_id'], $data['purpose'])->id);

        Toast::success(__('Request submitted.'));

        return to_route('certificates.show', $id);
    }

    public function show(CertificateRequest $certificateRequest): Response
    {
        Gate::authorize('viewOwn', $certificateRequest);

        return Inertia::render('certificates/show', self::detail($certificateRequest));
    }

    public function resubmit(ResubmitCertificateRequest $request, CertificateRequest $certificateRequest, CertificateWorkflow $workflow): RedirectResponse
    {
        /** @var array{purpose: string, version: int} $data */
        $data = $request->validated();

        Idempotency::run($request->user(), 'certificates.resubmit', $request->header(Idempotency::HEADER), $data + ['id' => $certificateRequest->id],
            function () use ($workflow, $certificateRequest, $data) {
                $workflow->resubmit($certificateRequest, (int) $data['version'], $data['purpose']);

                return $certificateRequest->id;
            });

        Toast::success(__('Request sent back for review.'));

        return to_route('certificates.show', $certificateRequest);
    }

    /**
     * Shared by the resident and staff detail pages. Timeline comes from the audit log (status
     * codes and times only).
     *
     * @return array<string, mixed>
     */
    public static function detail(CertificateRequest $request): array
    {
        $request->loadMissing(['type:id,name,requirements_text', 'certificate']);
        $certificate = $request->certificate;

        return [
            'request' => [
                'id' => $request->id,
                'reference' => $request->reference,
                'type' => $request->type->name,
                'requirements' => $request->type->requirements_text,
                'purpose' => $request->purpose,
                'status' => $request->status,
                'reason' => $request->reason,
                'version' => $request->version,
                'created_at' => $request->created_at?->toIso8601String(),
                'certificate' => $certificate === null ? null : [
                    'serial' => $certificate->serial,
                    'issued_at' => $certificate->issued_at->toIso8601String(),
                    'revoked_at' => $certificate->revoked_at?->toIso8601String(),
                ],
            ],
            'timeline' => AuditEvent::query()
                ->where('resource_type', 'certificate_request')
                ->where('resource_id', $request->id)
                ->orderBy('created_at')
                ->get(['action', 'to_status', 'created_at'])
                ->map(fn (AuditEvent $e) => [
                    'to_status' => $e->to_status,
                    'at' => $e->created_at->toIso8601String(),
                ])
                ->all(),
        ];
    }
}
