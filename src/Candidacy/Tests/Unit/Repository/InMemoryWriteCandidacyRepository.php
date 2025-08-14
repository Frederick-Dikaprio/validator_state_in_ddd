<?php

namespace Candidacy\Tests\Unit\Repository;

use Candidacy\Domain\Repository\WriteCandidacyRepository;
use Candidacy\Domain\Snapshots\CandidacySnapshot;

class InMemoryWriteCandidacyRepository implements WriteCandidacyRepository
{
    /**
     * @var CandidacySnapshot[]
     */
    public array $candidacies = [];

    #[\Override] public function add(CandidacySnapshot $candidacySnapshot): void
    {
        $this->candidacies[$candidacySnapshot->id] = $candidacySnapshot;
    }
}