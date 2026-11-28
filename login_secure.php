<?php
// VERSION SÉCURISÉE : requête préparée + password_verify().
require 'db.php';

$version = 'securisee';
$titre = 'Connexion (version sécurisée)';
$message = '';
$succes = false;
$requete = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    // Le mot de passe n'est pas inclus dans la requête SQL.
    $sql = 'SELECT id, login, password FROM users WHERE login = :login';
    $requete = $sql . "\n-- donnée envoyée à part : login = " . $login;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['password'])) {
            $succes = true;
            $message = 'Bienvenue ' . $user['login'];
        } else {
            // Même message que le login soit inconnu ou le mot de passe faux.
            $message = 'Identifiants incorrects';
        }
    } catch (PDOException $ex) {
        // Ne jamais afficher les détails techniques à l'utilisateur.
        $message = 'Une erreur est survenue. Réessayez plus tard.';
    }
}

require 'vue_login.php';
