<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Application\Command\Process\ProcessCandidacyHandler;
use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStateErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Exceptions\InvalidEmailException;
use Candidacy\Domain\Exceptions\InvalidFileException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\States\CompleteCandidacyState;
use Candidacy\Domain\States\RejectedCandidacyState;
use Candidacy\Domain\States\SubmittedCandidacyState;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;
use Candidacy\Tests\Unit\Builder\CandidacySUT;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use PHPUnit\Framework\TestCase;
use ServiceContainer;
use User\Domain\Enums\UserRoleEnum;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;
require_once __DIR__ . '/../../../../bootstrap.php';

class ProcessCandidacyTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();
        $this->readUserRepository = new InMemoryReadUserRepository();
        $this->receipRepository = ServiceContainer::getReceiptRepository();
    }

    /**
     * @throws InvalidEmailException
     * @throws NotFoundCandidacyException
     * @throws InvalidFileException|InvalidCandidacyException
     */
    public function test_can_move_from_draft_to_complete()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $completeState = CompleteCandidacyState::create($candidacy);

        $initData = CandidacySUT::initialize()
            ->withCandidacy($completeState, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)
            ->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::COMPLETE->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new ProcessCandidacyHandler($this->readCandidacyRepository, $this->readUserRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }

    /**
     * @throws \Candidacy\Domain\Exceptions\NotFoundCandidacyException
     * @throws \Candidacy\Domain\Exceptions\InvalidEmailException
     * @throws InvalidFileException|InvalidCandidacyException
     */
    public function test_only_recruiter_can_validate_from_submitted()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $submittedState = SubmittedCandidacyState::create($candidacy);

        $initData = CandidacySUT::initialize()
            ->withCandidacy($submittedState, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::SUBMITTED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new ProcessCandidacyHandler($this->readCandidacyRepository, $this->readUserRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);

        $receipt = $this->receipRepository->receipts[$initData->candidacy->snapshot()->id];

        if ($receipt !== null) {
            var_dump($receipt->receiptNumber);
        } else {
            var_dump("Receipt non créé.");
        }
    }

    /**
     * @throws InvalidEmailException
     * @throws InvalidFileException|InvalidCandidacyException
     * @throws NotFoundCandidacyException
     */
    public function test_other_roles_cannot_validate_from_submitted()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $submittedState = SubmittedCandidacyState::create($candidacy);

        $initData = CandidacySUT::initialize()
            ->withCandidacy($submittedState, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RH, $this->readUserRepository)->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::VALIDATED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new ProcessCandidacyHandler($this->readCandidacyRepository, $this->readUserRepository);
        $response = $handler->handle($command);

        $this->assertEquals(CandidacyStateErrorMessageEnum::ONLY_RECRUITER_CAN_VALIDATE_SUBMITTED_CANDIDACY,
            $response->message);
    }

    /**
     * @throws \Candidacy\Domain\Exceptions\NotFoundCandidacyException
     * @throws \Candidacy\Domain\Exceptions\InvalidCandidacyException
     * @throws \Candidacy\Domain\Exceptions\InvalidFileException
     * @throws \Candidacy\Domain\Exceptions\InvalidEmailException
     */
    public function test_only_recruiter_can_reject_from_submitted()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $submittedState = SubmittedCandidacyState::create($candidacy);

        $initData = CandidacySUT::initialize()
            ->withCandidacy($submittedState, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::REJECTED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new ProcessCandidacyHandler($this->readCandidacyRepository, $this->readUserRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }

    /**
     * @throws \Candidacy\Domain\Exceptions\NotFoundCandidacyException
     * @throws \Candidacy\Domain\Exceptions\InvalidCandidacyException
     * @throws \Candidacy\Domain\Exceptions\InvalidFileException
     * @throws \Candidacy\Domain\Exceptions\InvalidEmailException
     */
    public function test_rejected_can_be_reopened_by_recruiter()
    {
        $candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $submittedState = RejectedCandidacyState::create($candidacy);

        $initData = CandidacySUT::initialize()
            ->withCandidacy($submittedState, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::REJECTED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new ProcessCandidacyHandler($this->readCandidacyRepository, $this->readUserRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }
}