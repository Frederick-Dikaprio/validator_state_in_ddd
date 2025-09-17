<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Application\Command\Process\Submit\SubmitCandidacyHandler;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Events\CandidacySubmitted;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Tests\Unit\Builder\CandidacySUT;
use Candidacy\Tests\Unit\Repository\InMemoryDomainEventPublisher;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Shared\Domain\Events\DomainEventPublisher;
use User\Domain\Enums\UserRoleEnum;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class SubmitCandidacyTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();
        $this->readUserRepository = new InMemoryReadUserRepository();
        $this->inMemoryPublisher = new InMemoryDomainEventPublisher();
        $this->replaceDomainEventPublisherSingleton($this->inMemoryPublisher);
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function test_can_submitted_candidacy_from_complete()
    {
        $initData = CandidacySUT::initialize()
            ->withDefinedState(CandidacyStatusEnum::COMPLETE, $this->readCandidacyRepository)
            ->withUser(UserRoleEnum::RECRUITER, $this->readUserRepository)
            ->build();

        $command = new ProcessCandidacyCommand(
            candidacyId: $initData->candidacy->snapshot()->id,
            status: CandidacyStatusEnum::SUBMITTED->value,
            userId: $initData->user->snapshot()->id
        );

        $handler = new SubmitCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isUpdated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_UPDATED, $response->message);
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function test_can_not_submitted_candidacy_from_complete_when_is_draft()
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

        $handler = new SubmitCandidacyHandler($this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isUpdated);
        $this->assertEquals(CandidacyErrorMessageEnum::CANDIDACY_MUST_BE_COMPLETE, $response->message);
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function test_candidacy_complete_to_submitted_triggers_event()
    {
        $this->test_can_submitted_candidacy_from_complete();

        $this->assertCount(1, $this->inMemoryPublisher->publishedEvents);
        $this->assertInstanceOf(CandidacySubmitted::class, $this->inMemoryPublisher->publishedEvents[0]);
    }

    private function replaceDomainEventPublisherSingleton(DomainEventPublisher $publisher): void
    {
        $reflection = new ReflectionClass(DomainEventPublisher::class);
        $prop = $reflection->getProperty('instance');
        $prop->setValue(null, $publisher);
    }
}