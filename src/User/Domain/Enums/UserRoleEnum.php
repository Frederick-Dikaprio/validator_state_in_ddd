<?php

namespace User\Domain\Enums;

enum UserRoleEnum: string
{
    case RECRUITER = 'Recruteur';
    case RH = 'Ressources Humaines';
}
