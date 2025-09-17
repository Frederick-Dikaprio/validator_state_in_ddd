<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Application\Command\Process\Reject\RejectCandidacyHandler;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Tests\Unit\Builder\CandidacySUT;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use PHPUnit\Framework\TestCase;
use User\Domain\Enums\UserRoleEnum;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class RejectCandidacyTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();
        $this->readUserRepository = new InMemoryReadUserRepository();
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function test_only_recruiter_can_rejected_from_submitted()
    {
        $initData = CandidacySUT::initialize()
            ->withDefinedState(CandidacyStatusEnum::SUBMITTED, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)
            ->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::REJECTED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new RejectCandidacyHandler($this->readCandidacyRepository, $this->readUserRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }
}