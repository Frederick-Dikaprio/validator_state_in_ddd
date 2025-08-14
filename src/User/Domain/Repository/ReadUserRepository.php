<?php

namespace User\Domain\Repository;

use User\Domain\User;

interface ReadUserRepository
{
    public function ofId(?string $userId): ?User;
}