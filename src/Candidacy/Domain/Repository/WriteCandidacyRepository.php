<?php

namespace Candidacy\Domain\Repository;

use Candidacy\Domain\Snapshots\CandidacySnapshot;

interface WriteCandidacyRepository
{
    public function add(CandidacySnapshot $candidacySnapshot): void;
}