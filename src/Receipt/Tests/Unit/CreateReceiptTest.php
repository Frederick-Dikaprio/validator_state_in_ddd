<?php

namespace Receipt\Tests\Unit;

use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Events\CandidacySubmitted;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Exceptions\InvalidEmailException;
use Candidacy\Domain\Exceptions\InvalidFileException;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use Exception;
use PHPUnit\Framework\TestCase;
use Receipt\Application\Command\Create\CreateReceiptCommand;
use Receipt\Application\Command\Create\CreateReceiptHandler;
use Receipt\Domain\Enums\ReceiptMessageEnum;
use Receipt\Tests\Unit\Builder\ReceiptSUT;
use Receipt\Tests\Unit\Repository\InMemoryReceiptRepository;

class CreateReceiptTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->receiptRepository = new InMemoryReceiptRepository();
        $this->readCandidacyRepository = new InMemoryReadCandidacyRepository();
    }

    /**
     * @throws InvalidFileException
     * @throws InvalidEmailException
     * @throws InvalidCandidacyException
     * @throws Exception
     */
    public function test_creates_receipt_when_candidacy_submitted_event_has_been_published()
    {
        $initData = ReceiptSUT::initialize()
            ->withCandidacyState(
                statusEnum: CandidacyStatusEnum::SUBMITTED,
                readCandidacyRepository: $this->readCandidacyRepository
            )->build();

        $command = new CreateReceiptCommand(
            candidacyId: $initData->event->candidacyId,
            date: $initData->event->occurredOn()->format('D-m-Y H:i:s')
        );

        $handler = new CreateReceiptHandler($this->receiptRepository, $this->readCandidacyRepository);
        $response = $handler->handle($command);

        $this->assertInstanceOf(CandidacySubmitted::class, $initData->event);

        $this->assertCount(1, $this->receiptRepository->receipts);
        $this->assertTrue($response->isCreated);
        $this->assertEquals(ReceiptMessageEnum::RECEIPT_CREATED, $response->message);
        $this->assertEquals($initData->event->candidacyId, $response->candidacyId);
    }
}