<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Process\Complete\CompleteCandidacyHandler;
use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\CustomInvalidArgumentException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Tests\Unit\Builder\CandidacySUT;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use PHPUnit\Framework\TestCase;
use User\Domain\Enums\UserRoleEnum;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class CompleteCandidacyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();
        $this->readUserRepository = new InMemoryReadUserRepository();
    }

    /**
     * @throws NotFoundCandidacyException
     * @throws CustomInvalidArgumentException
     */
    public function test_can_complete_candidacy_from_draft()
    {
        $initData = CandidacySUT::initialize()
            ->withDefinedState(CandidacyStatusEnum::DRAFT, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)
            ->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::COMPLETE->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new CompleteCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }

    /**
     * @throws NotFoundCandidacyException
     * @throws CustomInvalidArgumentException
     */
    public function test_can_not_complete_candidacy_from_draft_whit_another_state()
    {
        $initData = CandidacySUT::initialize()
            ->withDefinedState(CandidacyStatusEnum::DRAFT, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)
            ->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::SUBMITTED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new CompleteCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isUpdated);
        $this->assertEquals(CandidacyErrorMessageEnum::INVALIDE_CANDIDACY_STATE, $response->message);
    }
}