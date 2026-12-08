<?php

namespace App\Enums;

enum RequestStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderSdmReview = 'under_sdm_review';
    case UnderFinanceReview = 'under_finance_review';
    case UnderPimpinanReview = 'under_pimpinan_review';
    case FullyApproved = 'fully_approved';
    case Rejected = 'rejected';
    case RevisionRequired = 'revision_required';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderSdmReview => 'Pending SDM',
            self::UnderFinanceReview => 'Pending Finance',
            self::UnderPimpinanReview => 'Pending Pimpinan',
            self::FullyApproved => 'Approved',
            self::Rejected => 'Rejected',
            self::RevisionRequired => 'Revision Required',
            self::Cancelled => 'Cancelled',
        };
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::Draft, self::RevisionRequired]);
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::FullyApproved, self::Rejected, self::Cancelled]);
    }

    public function isPending(): bool
    {
        return in_array($this, [
            self::Submitted,
            self::UnderSdmReview,
            self::UnderFinanceReview,
            self::UnderPimpinanReview,
        ]);
    }

    /** Status color key for badges */
    public function badgeColor(): string
    {
        return match ($this) {
            self::Draft => 'zinc',
            self::Submitted, self::UnderSdmReview, self::UnderFinanceReview, self::UnderPimpinanReview => 'yellow',
            self::FullyApproved => 'green',
            self::Rejected => 'red',
            self::RevisionRequired => 'orange',
            self::Cancelled => 'zinc',
        };
    }

    /** Map an approval step order to the "pending" status for that stage */
    public static function pendingForStep(int $step): self
    {
        return match ($step) {
            1 => self::UnderSdmReview,
            2 => self::UnderFinanceReview,
            3 => self::UnderPimpinanReview,
            default => throw new \InvalidArgumentException("Unknown approval step: {$step}"),
        };
    }
}
