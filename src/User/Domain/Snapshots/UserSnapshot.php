<?php

namespace User\Domain\Snapshots;

class UserSnapshot
{
    /**
     * @param string $id
     * @param string $fullName
     * @param string $role
     */
    public function __construct(
        public string $id,
        public string $fullName,
        public string $role
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'fullName' => $this->fullName,
            'role' => $this->role,
        ];
    }
}