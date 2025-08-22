<?php

namespace Receipt\Application\Command\Create;

class CreateReceiptHandler
{

    /**
     * @param \Receipt\Domain\Repository\WriteReceiptRepository $writeReceiptRepository
     */
    public function __construct(\Receipt\Domain\Repository\WriteReceiptRepository $writeReceiptRepository)
    {
    }
}