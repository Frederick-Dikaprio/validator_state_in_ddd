<?php

use Receipt\Domain\Subscriber\ReceiptSubscriber;
use Receipt\Tests\Unit\Repository\InMemoryReceiptRepository;
use Shared\Domain\Events\DomainEventPublisher;

require_once __DIR__ . '/vendor/autoload.php';

class ServiceContainer
{
    private static ?InMemoryReceiptRepository $receiptRepository = null;

    public static function getReceiptRepository(): InMemoryReceiptRepository
    {
        if (self::$receiptRepository === null) {
            self::$receiptRepository = new InMemoryReceiptRepository();
        }
        return self::$receiptRepository;
    }
}

$writeReceiptRepository = ServiceContainer::getReceiptRepository();

$receiptSubscriber = new ReceiptSubscriber($writeReceiptRepository);

$publisher = DomainEventPublisher::instance();
$publisher->subscribe($receiptSubscriber);