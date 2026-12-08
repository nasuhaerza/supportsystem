<?php

namespace App\Enums;

enum CandidateStatus: string
{
    case Registered = 'registered';
    case DocumentReview = 'document_review';
    case IncompleteDocuments = 'incomplete_documents';
    case AdministrativeEligible = 'administrative_eligible';
    case AdministrativeIneligible = 'administrative_ineligible';
    case Shortlisted = 'shortlisted';
    case Interview = 'interview';
    case FinalReview = 'final_review';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Registered',
            self::DocumentReview => 'Document Review',
            self::IncompleteDocuments => 'Incomplete Documents',
            self::AdministrativeEligible => 'Administrative Eligible',
            self::AdministrativeIneligible => 'Administrative Ineligible',
            self::Shortlisted => 'Shortlisted',
            self::Interview => 'Interview',
            self::FinalReview => 'Final Review',
            self::Accepted => 'Accepted',
            self::Rejected => 'Rejected',
            self::Withdrawn => 'Withdrawn',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Registered => 'zinc',
            self::DocumentReview => 'yellow',
            self::IncompleteDocuments => 'orange',
            self::AdministrativeEligible => 'blue',
            self::AdministrativeIneligible => 'red',
            self::Shortlisted => 'purple',
            self::Interview => 'indigo',
            self::FinalReview => 'cyan',
            self::Accepted => 'green',
            self::Rejected => 'red',
            self::Withdrawn => 'zinc',
        };
    }

    /** Whether further status changes are allowed by default. */
    public function isFinal(): bool
    {
        return in_array($this, [self::Accepted, self::Rejected, self::Withdrawn]);
    }

    /**
     * Valid transitions FROM this status.
     *
     * @return array<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Registered => [self::DocumentReview, self::Withdrawn],
            self::DocumentReview => [self::IncompleteDocuments, self::AdministrativeEligible, self::AdministrativeIneligible, self::Withdrawn],
            self::IncompleteDocuments => [self::DocumentReview, self::AdministrativeIneligible, self::Withdrawn],
            self::AdministrativeEligible => [self::Shortlisted, self::Rejected, self::Withdrawn],
            self::AdministrativeIneligible => [self::Rejected, self::Withdrawn],
            self::Shortlisted => [self::Interview, self::Rejected, self::Withdrawn],
            self::Interview => [self::FinalReview, self::Rejected, self::Withdrawn],
            self::FinalReview => [self::Accepted, self::Rejected, self::Withdrawn],
            self::Accepted, self::Rejected, self::Withdrawn => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /** @return array<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
