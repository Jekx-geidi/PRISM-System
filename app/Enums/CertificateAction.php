<?php

namespace App\Enums;

use App\Models\CertificateRequest;

/**
 * Staff certificate transitions and who may perform them (UF.md).
 */
enum CertificateAction: string
{
    case StartReview = 'start_review';
    case Return = 'return';
    case Approve = 'approve';
    case Reject = 'reject';

    public function role(): Role
    {
        return match ($this) {
            self::StartReview, self::Return => Role::Secretary,
            self::Approve, self::Reject => Role::Captain,
        };
    }

    public function fromStatus(): string
    {
        return match ($this) {
            self::StartReview, self::Return => CertificateRequest::SUBMITTED,
            self::Approve, self::Reject => CertificateRequest::UNDER_REVIEW,
        };
    }

    public function toStatus(): string
    {
        return match ($this) {
            self::StartReview => CertificateRequest::UNDER_REVIEW,
            self::Return => CertificateRequest::NEEDS_CORRECTION,
            self::Approve => CertificateRequest::APPROVED,
            self::Reject => CertificateRequest::REJECTED,
        };
    }

    public function requiresReason(): bool
    {
        return $this === self::Return || $this === self::Reject;
    }

    public function auditAction(): string
    {
        return match ($this) {
            self::StartReview => 'certificate_request.review_started',
            self::Return => 'certificate_request.returned',
            self::Approve => 'certificate_request.approved',
            self::Reject => 'certificate_request.rejected',
        };
    }

    /**
     * Fixed code for the audit log; the free-text reason stays on the request only.
     */
    public function reasonCode(): ?string
    {
        return match ($this) {
            self::Return => 'returned_for_correction',
            self::Reject => 'rejected_by_captain',
            default => null,
        };
    }

    /**
     * Actions this user may take on a request in the given state.
     *
     * @param  array<Role>  $roles
     * @return list<self>
     */
    public static function availableFor(array $roles, string $status): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $action) => $action->fromStatus() === $status && in_array($action->role(), $roles, true),
        ));
    }
}
