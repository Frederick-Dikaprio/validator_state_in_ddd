<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Process\Update\UpdateCandidacyCommand;
use Candidacy\Application\Command\Process\Update\UpdateCandidacyHandler;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Tests\Unit\Builder\CandidacySUT;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use Candidacy\Tests\Unit\Repository\InMemoryWriteCandidacyRepository;
use DateTime;
use PHPUnit\Framework\TestCase;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class UpdateCandidacyTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->writeCandidacyRepository = new InMemoryWriteCandidacyRepository();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();
        $this->readUserRepository = new InMemoryReadUserRepository();
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function test_can_update_candidacy_when_is_draft_state()
    {
        $initDatas = CandidacySUT::initialize()
            ->withDefinedState(CandidacyStatusEnum::DRAFT, $this->readCandidacyRepository)
            ->build();

        $command = new UpdateCandidacyCommand(
            candidacyId: $initDatas->candidacy->snapshot()->id,
            fullName: 'John Doe',
            email: 'malock@gmail.com',
            dateOfBirth: (new DateTime('today'))->modify('-19 years')->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new UpdateCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function test_cannot_update_candidacy_when_is_not_draft_state()
    {
        $initData = CandidacySUT::initialize()
            ->withDefinedState(CandidacyStatusEnum::COMPLETE, $this->readCandidacyRepository)
            ->build();

        $command = new UpdateCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            fullName: 'John Doe',
            email: 'malock@gmail.com',
            dateOfBirth: (new DateTime('today'))->modify('-18 years')->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new UpdateCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isUpdated);
        $this->assertEquals(CandidacyErrorMessageEnum::CANDIDACY_NOT_UPDATED, $response->message);
    }
}