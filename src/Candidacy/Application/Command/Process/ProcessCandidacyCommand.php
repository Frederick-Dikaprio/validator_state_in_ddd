<?php

namespace Candidacy\Application\Command\Process;

class ProcessCandidacyCommand
{
    public function __construct(
        public string  $candidacyId,
        public string  $status,
        public ?string $userId
    ){}
}