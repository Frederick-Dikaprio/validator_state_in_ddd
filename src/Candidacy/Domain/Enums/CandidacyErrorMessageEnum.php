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

}
