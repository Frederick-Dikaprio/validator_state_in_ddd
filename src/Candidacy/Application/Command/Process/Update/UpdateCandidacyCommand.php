<?php

namespace Candidacy\Application\Command\Process\Update;

class UpdateCandidacyCommand
{
    public function __construct(
        public string  $candidacyId,
        public ?string  $fullName,
        public ?string  $email,
        public ?string  $dateOfBirth,
        public ?string $cvFileName,
    ){}
}