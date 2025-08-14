<?php

namespace Candidacy\Tests\Unit;

use Candidacy\Application\Command\Initialize\InitializeCandidacyCommand;
use Candidacy\Application\Command\Initialize\InitializeCandidacyHandler;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Tests\Unit\Repository\InMemoryWriteCandidacyRepository;
use DateTime;
use PHPUnit\Framework\TestCase;

class InitializeCandidacyTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->writeCandidacyRepository = new InMemoryWriteCandidacyRepository();
    }

    public function test_can_initialize_candidacy()
    {
        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');

        $command = new InitializeCandidacyCommand(
            fullName: 'John Doe',
            email: 'fred@gmail.com',
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new InitializeCandidacyHandler($this->writeCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertTrue($response->isCreated);
        $this->assertEquals(CandidacyMessageEnum::CANDIDACY_SAVED, $response->message);
    }

    public function test_cannot_initialize_candidacy_with_invalid_email()
    {
        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');

        $command = new InitializeCandidacyCommand(
            fullName: 'John Doe',
            email: 'temp-mail.org',
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new InitializeCandidacyHandler($this->writeCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isCreated);
        $this->assertEquals(CandidacyErrorMessageEnum::INVALID_EMAIL . $command->email,
            $response->message);
    }

    public function test_cannot_initialize_candidacy_with_temporary_email()
    {
        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');

        $command = new InitializeCandidacyCommand(
            fullName: 'John Doe',
            email: 'john.doe@yopmail.com',
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: null
        );

        $handler = new InitializeCandidacyHandler($this->writeCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isCreated);
        $this->assertEquals(CandidacyErrorMessageEnum::INVALID_TEMPORARY_EMAIL . $command->email,
            $response->message);
    }

    public function test_cannot_initialize_candidacy_with_invalid_file()
    {
        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');

        $command = new InitializeCandidacyCommand(
            fullName: 'John Doe',
            email: 'fred@gmail.com',
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: 'cv.txt'
        );

        $handler = new InitializeCandidacyHandler($this->writeCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isCreated);
        $this->assertEquals(sprintf(
            CandidacyErrorMessageEnum::INVALID_FILE_EXTENSION,
            $command->cvFileName
        ), $response->message);
    }

    public function test_cannot_initialize_candidacy_with_not_required_age()
    {
        $command = new InitializeCandidacyCommand(
            fullName: 'John Doe',
            email: 'fred@gmail.com',
            dateOfBirth:  (new DateTime('today'))->format('Y-m-d'),
            cvFileName: 'cv.pdf'
        );

        $handler = new InitializeCandidacyHandler($this->writeCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertFalse($response->isCreated);
        $this->assertEquals(CandidacyErrorMessageEnum::INVALID_AGE, $response->message);
    }
}