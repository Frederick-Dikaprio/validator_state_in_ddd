<?php

namespace Candidacy\Domain\Enums;

enum CandidacyStateErrorMessageEnum: string
{
    const string INVALID_TRANSITION = "Transition non autorisée : de '%s' vers '%s'";
    const string DRAFT_CANDIDACY_CAN_NOT_BE_SUBMITTED = "Une candidature en brouillon ne peut pas être validée directement. Elle doit d'abord être complète.";
    const string DRAFT_CANDIDACY_CAN_NOT_BE_VALIDATED = "Une candidature en brouillon ne peut pas être validée.";
    const string DRAFT_CANDIDACY_CAN_NOT_BE_REJECTED = "Une candidature en brouillon ne peut pas être rejetée.";
    const string STATE_NOT_AVAILABLE = "Le status '%s' n'est pas pris en compte par le système.";
    const string UNEXPECTED_VALIDATION_ERROR = "Erreur inattendue lors de la validation.";
    const string ONLY_RECRUITER_CAN_VALIDATE_SUBMITTED_CANDIDACY = "Seul un recruteur peut valider une candidature soumise.";
}
