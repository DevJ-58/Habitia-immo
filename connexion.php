<?php
// ============================================================
//  connexion.php — Connexion PDO partagée
//  À placer à la racine du projet (hors admin et site_officiel)
//  Inclure avec : require_once __DIR__ . '/../connexion.php';
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'agence_immo');
define('DB_USER', 'root');       // Modifier selon votre configuration
define('DB_PASS', 'frejus12');           // Modifier selon votre configuration
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // En production, ne jamais afficher l'erreur brute
    error_log('Erreur de connexion : ' . $e->getMessage());
    die('Une erreur est survenue. Veuillez réessayer plus tard.');
}
