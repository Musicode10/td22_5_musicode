<?php

function connexionMusicode(): PDO
{
    require_once __DIR__ . '/../vendor/autoload.php';
    Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

    // les valeurs par défaut correspondent à la base Musicode sous XAMPP en local.
    $hote = $_ENV['MUSICODE_DB_HOST'] ?? '127.0.0.1';
    $port = $_ENV['MUSICODE_DB_PORT'] ?? '3306';
    $nom = $_ENV['MUSICODE_DB_NAME'] ?? 'Musicode';
    $utilisateur = $_ENV['MUSICODE_DB_USER'] ?? 'root';
    $motDePasse = $_ENV['MUSICODE_DB_PASSWORD'] ?? '';

    return new PDO("mysql:host={$hote};port={$port};dbname={$nom};charset=utf8mb4", $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function creerUtilisateur(PDO $bd, string $nom, string $email, string $hachage): void
{
    $requete = $bd->prepare('INSERT INTO Utilisateur (nom_affichage, email, mot_de_passe_hash) VALUES (?, ?, ?)');
    $requete->execute([$nom, $email, $hachage]);
}

function trouverUtilisateurParEmail(PDO $bd, string $email): array|false
{
    $requete = $bd->prepare('SELECT id_utilisateur, nom_affichage, mot_de_passe_hash FROM Utilisateur WHERE email = ?');
    $requete->execute([$email]);
    return $requete->fetch(PDO::FETCH_ASSOC);
}
