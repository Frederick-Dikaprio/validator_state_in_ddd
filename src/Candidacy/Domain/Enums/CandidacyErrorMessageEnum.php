<?php

namespace Candidacy\Domain\Enums;

enum CandidacyErrorMessageEnum: string
{
    const string INVALID_EMAIL = "Format d'adresse e-mail non valide: ";
    const string INVALID_FILE = "Le fichier n'est pas valide. Seuls les fichiers PDF sont acceptés.";
    const string INVALID_TEMPORARY_EMAIL = "Les adresses e-mail temporaires ne sont pas autorisées: ";
    const string INVALID_FILE_EXTENSION = "Le fichier '%s' n'est pas valide. Seuls les fichiers PDF sont acceptés.";
    const string INVALID_NAME = 'Le nom ne peut pas être vide ou inférieur à 2 caractères.';
    const string INVALID_AGE = 'L\'âge doit être supérieur ou égal à 18 ans.';
    const string CANDIDACY_NOT_UPDATED = 'La candidature ne peut être modifiée que lorsqu’elle est en brouillon.';
    const string CANDIDACY_STATUS_NOT_MATCH = 'La candidature ne peut pas être traité car son état ne correspond pas à l’état attendu.';
    const string INVALIDE_CANDIDACY_STATE = 'État de candidature invalide.';
    const string CANDIDACY_MUST_BE_COMPLETE = 'La candidature doit être complétée avant de pouvoir être soumise.';
    const string CANDIDACY_MUST_BE_SUBMITTED = 'La candidature doit être soumise avant de pouvoir être validée ou rejetée.';
    const string CANDIDACY_NOT_SUBMIT_IN_DRAFT ='Une candidature à l\'état brouillon ne peut être soumise.';
    const string CANDIDACY_NOT_VALIDATED_IN_DRAFT = 'Une candidature à l\'état brouillon ne peut être Validé.';
    const string CANDIDACY_NOT_REJECTED_IN_DRAFT = 'Une candidature à l\'état brouillon ne peut être rejetée.';
}
