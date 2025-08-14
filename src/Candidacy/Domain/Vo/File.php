<?php

namespace Candidacy\Domain\Vo;

use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Exceptions\InvalidFileException;

readonly class File
{
    const array EXTENSIONS_ALLOWED = [
        'pdf',
    ];

    private function __construct(
        public string $fileName,
    ){}

    /**
     * @throws InvalidFileException
     */
    public static function create(string $fileName): self
    {
        self::validate($fileName);

        return new self($fileName);
    }

    /**
     * @param string $fileName
     * @return void
     * @throws InvalidFileException
     */
    public static function validate(string $fileName): void
    {
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($extension, self::EXTENSIONS_ALLOWED, true)) {
            throw new InvalidFileException(sprintf(
                CandidacyErrorMessageEnum::INVALID_FILE_EXTENSION,
                $fileName
            ));
        }
    }
}