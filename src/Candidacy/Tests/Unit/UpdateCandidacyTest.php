<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Update\UpdateCandidacyCommand;
use Candidacy\Application\Command\Update\UpdateCandidacyHandler;
use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\States\CompleteCandidacyState;
use Candidacy\Domain\States\DraftCandidacyState;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;
use Candidacy\Tests\Unit\Builder\CandidacySUT;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use Candidacy\Tests\Unit\Repository\InMemoryWriteCandidacyRepository;
use DateTime;
use PHPUnit\Framework\TestCase;

class UpdateCandidacyTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->writeCandidacyRepository = new InMemoryWriteCandidacyRepository();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();

    }

    /**
     * @throws \Candidacy\Domain\Exceptions\InvalidFileException
     * @throws \Candidacy\Domain\Exceptions\InvalidEmailException
     * @throws \Candidacy\Domain\Exceptions\InvalidCandidacyException
     * @throws \Candidacy\Domain\Exceptions\NotFoundCandidacyException
     */
    public function test_can_update_candidacy_when_is_draft_state()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $draftState = DraftCandidacyState::create($candidacy);

        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');
        $initData = CandidacySUT::initialize()
            ->withCandidacy($draftState, $this->readCandidacyRepository)
            ->build();

        $command = new UpdateCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            fullName: 'John Doe',
            email: 'malock@gmail.com',
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new UpdateCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }

    /**
     * @throws \Candidacy\Domain\Exceptions\InvalidFileException
     * @throws \Candidacy\Domain\Exceptions\InvalidEmailException
     * @throws \Candidacy\Domain\Exceptions\InvalidCandidacyException
     * @throws \Candidacy\Domain\Exceptions\NotFoundCandidacyException
     */
    public function test_cannot_update_candidacy_when_is_not_draft_state()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $completeState = CompleteCandidacyState::create($candidacy);

        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');
        $initData = CandidacySUT::initialize()
            ->withCandidacy($completeState, $this->readCandidacyRepository)
            ->build();

        $command = new UpdateCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            fullName: 'John Doe',
            email: 'malock@gmail.com',
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new UpdateCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isUpdated);
        $this->assertEquals(CandidacyErrorMessageEnum::CANDIDACY_NOT_UPDATED, $response->message);
    }
}