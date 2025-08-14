<?php

namespace User\Tests\Unit\Repository;

use User\Domain\Repository\ReadUserRepository;
use User\Domain\User;

class InMemoryReadUserRepository implements ReadUserRepository
{
    /**
     * @var User[]
     */
    public array $users = [];

    #[\Override] public function ofId(?string $userId): ?User
    {
        return $this->users[$userId] ?? null;
    }
}