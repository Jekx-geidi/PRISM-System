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
    case Issue = 'issue';
    case Revoke = 'revoke';

    public function role(): Role
    {
        return match ($this) {
            self::StartReview, self::Return, self::Issue => Role::Secretary,
            self::Approve, self::Reject, self::Revoke => Role::Captain,
        };
    }

    public function fromStatus(): string
    {
        return match ($this) {
            self::StartReview, self::Return => CertificateRequest::SUBMITTED,
            self::Approve, self::Reject => CertificateRequest::UNDER_REVIEW,
            self::Issue => CertificateRequest::APPROVED,
            self::Revoke => CertificateRequest::ISSUED,
        };
    }

    public function toStatus(): string
    {
        return match ($this) {
            self::StartReview => CertificateRequest::UNDER_REVIEW,
            self::Return => CertificateRequest::NEEDS_CORRECTION,
            self::Approve => CertificateRequest::APPROVED,
            self::Reject => CertificateRequest::REJECTED,
            self::Issue => CertificateRequest::ISSUED,
            self::Revoke => CertificateRequest::REVOKED,
        };
    }

    public function requiresReason(): bool
    {
        return in_array($this, [self::Return, self::Reject, self::Revoke], true);
    }

    public function auditAction(): string
    {
        return 'certificate_request.'.match ($this) {
            self::StartReview => 'review_started',
            self::Return => 'returned',
            self::Approve => 'approved',
            self::Reject => 'rejected',
            self::Issue => 'issued',
            self::Revoke => 'revoked',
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
            self::Revoke => 'revoked_by_captain',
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
