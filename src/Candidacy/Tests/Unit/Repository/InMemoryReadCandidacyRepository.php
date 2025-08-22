<?php

namespace Candidacy\Tests\Unit\Repository;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Repository\ReadCandidacyRepository;
use Candidacy\Domain\Snapshots\CandidacySnapshot;

class InMemoryReadCandidacyRepository implements ReadCandidacyRepository
{
    /**
     * @var Candidacy[]
     */
    public array $candidacies = [];

    #[\Override] public function ofId(string $candidacyId): ?Candidacy
    {
        return $this->candidacies[$candidacyId];
    }

    #[\Override] public function update(Candidacy $candidacySnapshot): void
    {
        if (isset($this->candidacies[$candidacySnapshot->snapshot()->id])) {
            $this->candidacies[$candidacySnapshot->snapshot()->id] = $candidacySnapshot;
        }
    }
}