<?php

namespace Candidacy\Domain\Vo;

use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Exceptions\InvalidEmailException;

class Email
{
    private function __construct(
        public string $value
    ){}

    private static array $temporaryDomains = [
        '10minutemail.com',
        'guerrillamail.com',
        'tempmail.org',
        'throwaway.email',
        'temp-mail.org',
        'mailinator.com',
        'yopmail.com'
    ];

    /**
     * @throws InvalidEmailException
     */
    public static function create(string $value): self
    {
        $value = strtolower(trim($value));

        if (!self::isValid($value)) {
            throw new InvalidEmailException(CandidacyErrorMessageEnum::INVALID_EMAIL . $value);
        }

        if (self::isTemporary($value)) {
            throw new InvalidEmailException(CandidacyErrorMessageEnum::INVALID_TEMPORARY_EMAIL . $value);
        }

        return new self($value);
    }

    public static function isValid(string $value): bool
    {
        return self::isValidFormat($value);
    }

    public static function isTemporary(string $value): bool
    {
        $domain = self::getDomain($value);
        return in_array($domain, self::$temporaryDomains, true);
    }

    private static function isValidFormat(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    private static function getDomain(string $value): string
    {
        $parts = explode('@', $value);
        return count($parts) === 2 ? $parts[1] : '';
    }
}