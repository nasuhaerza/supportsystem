<?php

namespace App\Enums;

enum RequestStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderSdmReview = 'under_sdm_review';
    case SdmApproved = 'sdm_approved';
    case UnderFinanceReview = 'under_finance_review';
    case FinanceApproved = 'finance_approved';
    case UnderPimpinanReview = 'under_pimpinan_review';
    case FullyApproved = 'fully_approved';
    case Rejected = 'rejected';
    case RevisionRequired = 'revision_required';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderSdmReview => 'Under SDM Review',
            self::SdmApproved => 'SDM Approved',
            self::UnderFinanceReview => 'Under Finance Review',
            self::FinanceApproved => 'Finance Approved',
            self::UnderPimpinanReview => 'Under Pimpinan Review',
            self::FullyApproved => 'Fully Approved',
            self::Rejected => 'Rejected',
            self::RevisionRequired => 'Revision Required',
        };
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::Draft, self::RevisionRequired]);
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::FullyApproved, self::Rejected]);
    }
}
