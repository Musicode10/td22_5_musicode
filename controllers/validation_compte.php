<?php

function nomAffichageValide(string $nom): bool
{
    return preg_match('/\A[^\p{C}]{1,100}\z/u', $nom) === 1;
}

function motDePasseValide(string $motDePasse): bool
{
    return $motDePasse !== '' && strlen($motDePasse) <= 72 && !str_contains($motDePasse, "\0");
}

function erreursNouveauMotDePasse(string $motDePasse, string $confirmation): array
{
    $erreurs = [];
    if (!motDePasseValide($motDePasse) || preg_match('/.{8}/us', $motDePasse) !== 1) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères et au plus 72 octets.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe doivent correspondre.';
    }
    return $erreurs;
}
