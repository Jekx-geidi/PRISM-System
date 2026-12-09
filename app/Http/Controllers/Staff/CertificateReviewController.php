<?php

namespace App\Http\Controllers\Staff;

use App\Actions\Certificates\CertificateIssuer;
use App\Actions\Certificates\CertificateWorkflow;
use App\Enums\CertificateAction;
use App\Enums\Role;
use App\Http\Controllers\CertificateRequestController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\TransitionCertificateRequest;
use App\Models\CertificateRequest;
use App\Support\Audit;
use App\Support\Idempotency;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * UIS /staff/certificates review queue. List is role-gated (403); object routes use the policy (404).
 */
class CertificateReviewController extends Controller
{
    private const STATUSES = [
        CertificateRequest::SUBMITTED, CertificateRequest::NEEDS_CORRECTION, CertificateRequest::UNDER_REVIEW,
        CertificateRequest::APPROVED, CertificateRequest::REJECTED, CertificateRequest::ISSUED, CertificateRequest::REVOKED,
    ];

    public function index(Request $request): Response
    {
        $user = $request->user();
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'q' => ['nullable', 'string', 'max:30'],
        ]);
        $status = $filters['status'] ?? ($user->hasRole(Role::Secretary) ? CertificateRequest::SUBMITTED : CertificateRequest::UNDER_REVIEW);
        $q = trim((string) ($filters['q'] ?? ''));

        $requests = CertificateRequest::query()
            ->with(['type:id,name', 'resident:id,given_name,family_name'])
            ->where('status', $status)
            ->when($q !== '', fn ($query) => $query->where('reference', 'ilike', '%'.addcslashes($q, '%_\\').'%'))
            ->oldest()
            ->paginate(20)
            ->withQueryString()
            ->through(fn (CertificateRequest $r) => [
                'id' => $r->id,
                'reference' => $r->reference,
                'type' => $r->type->name,
                'requester' => $r->resident->fullName(),
                'status' => $r->status,
                'created_at' => $r->created_at?->toIso8601String(),
            ]);

        return Inertia::render('staff/certificates/index', [
            'requests' => $requests,
            'filters' => ['status' => $status, 'q' => $q],
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Request $request, CertificateRequest $certificateRequest): Response
    {
        Gate::authorize('review', $certificateRequest);
        Audit::record('certificate_request.viewed', 'certificate_request', $certificateRequest->id);

        $resident = $certificateRequest->resident;

        return Inertia::render('staff/certificates/show', CertificateRequestController::detail($certificateRequest) + [
            'requester' => [
                'reference' => $resident->reference,
                'name' => $resident->fullName(),
                'residency_status' => $resident->residency_status,
            ],
            'actions' => array_map(
                fn (CertificateAction $a) => $a->value,
                CertificateAction::availableFor($request->user()->roleNames(), $certificateRequest->status),
            ),
        ]);
    }

    public function transition(TransitionCertificateRequest $request, CertificateRequest $certificateRequest, CertificateWorkflow $workflow, CertificateIssuer $issuer): RedirectResponse
    {
        $action = $request->action();
        $user = $request->user();

        if (! $user->hasRole($action->role())) {
            abort(403, __('Your role cannot perform this step.'));
        }

        /** @var array{action: string, version: int, reason?: string|null} $data */
        $data = $request->validated();

        Idempotency::run($user, 'staff.certificates.transition', $request->header(Idempotency::HEADER), $data + ['id' => $certificateRequest->id],
            function () use ($workflow, $issuer, $user, $certificateRequest, $action, $data) {
                if ($action === CertificateAction::Issue) {
                    $issuer->issue($certificateRequest, (int) $data['version'], $user);
                } else {
                    $workflow->apply($certificateRequest, $action, (int) $data['version'], $data['reason'] ?? null);
                }

                return $certificateRequest->id;
            });

        Toast::success(__('Request updated.'));

        return to_route('staff.certificates.show', $certificateRequest);
    }
}
