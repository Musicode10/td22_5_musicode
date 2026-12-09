<?php

function connexionMusicode(): PDO
{
    require_once __DIR__ . '/../vendor/autoload.php';
    Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

    // les valeurs par défaut correspondent à la base Musicode sous XAMPP en local.
    $hote = $_ENV['BDD_HOST'] ?? '127.0.0.1';
    $port = $_ENV['MUSICODE_DB_PORT'] ?? '3306';
    $nom = $_ENV['BDD_NAME'] ?? 'Musicode';
    $utilisateur = $_ENV['BDD_USER'] ?? 'root';
    $motDePasse = $_ENV['BDD_PASSWORD'] ?? '';

    return new PDO("mysql:host={$hote};port={$port};dbname={$nom};charset=utf8mb4", $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
