<?php

namespace Receipt\Tests\Unit;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Events\CandidacySubmitted;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Snapshots\CandidacySnapshot;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;
use PHPUnit\Framework\TestCase;
use Receipt\Domain\Subscriber\ReceiptSubscriber;
use Receipt\Tests\Unit\Repository\InMemoryReceiptRepository;

class ReceiptSubscriberTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->receiptRepository = new InMemoryReceiptRepository();
        $this->subscriber = new ReceiptSubscriber($this->receiptRepository);
    }

    /**
     * @throws \Exception
     */
    public function test_creates_receipt_when_candidacy_submitted_event_is_handled(): void
    {
        $candidacy = Candidacy::create(
            fullName: 'John Doe',
            email: Email::create('johnDoe@gmail.com'),
            dateOfBirth: '1990-01-01',
            cvFileName: File::create('cv.pdf'),
        );

        $event = new CandidacySubmitted(
            candidacyId: $candidacy->snapshot()->id,
            receiptNumber: $candidacy->generateReceiptNumber()
        );

        $this->subscriber->handle($event);

        $this->assertCount(1, $this->receiptRepository->receipts);
        $createdReceipt = $this->receiptRepository->receipts[$candidacy->snapshot()->id];
        $this->assertEquals($candidacy->snapshot()->id, $createdReceipt->candidacyId);
        $this->assertEquals($candidacy->generateReceiptNumber(), $createdReceipt->receiptNumber);
    }
}