<?php

namespace User\Domain;

use User\Domain\Snapshots\UserSnapshot;

class User
{
    private function __construct(
        private readonly string $id,
        private string $fullName,
        private string $role
    )
    {
    }

    public static function create(string $fullName, string $role): self
    {
        return new self(
            id: uniqid(),
            fullName: $fullName,
            role: $role
        );
    }

    public function snapshot(): UserSnapshot
    {
        return new UserSnapshot(
            id: $this->id,
            fullName: $this->fullName,
            role: $this->role
        );
    }
}