<?php

namespace Candidacy\Domain\Enums;

use Candidacy\Domain\Exceptions\CustomInvalidArgumentException;

enum CandidacyStatusEnum: string
{
    case DRAFT = 'draft';
    case COMPLETE = 'complete';
    case SUBMITTED = 'submitted';
    case VALIDATED = 'validated';
    case REJECTED = 'rejected';

    public function getDisplayName(): string
    {
        return match ($this) {
            self::DRAFT => 'Brouillon',
            self::COMPLETE => 'Complèt',
            self::SUBMITTED => 'Soumis',
            self::VALIDATED => 'Validé',
            self::REJECTED => 'Rejeté',
        };
    }

    /**
     * @param string $value
     * @return self
     * @throws CustomInvalidArgumentException
     */
    public static function in(string $value): self
    {
        $status = self::tryFrom($value);
        if (!$status) throw new CustomInvalidArgumentException(
            sprintf(CandidacyStateErrorMessageEnum::STATE_NOT_AVAILABLE, $value)
        );

        return $status;
    }
}
