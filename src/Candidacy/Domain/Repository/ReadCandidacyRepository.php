<?php

namespace Candidacy\Domain\Repository;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Snapshots\CandidacySnapshot;

interface ReadCandidacyRepository
{
    public function ofId(string $candidacyId): ?Candidacy;

    public function update(CandidacySnapshot $candidacySnapshot): void;
}