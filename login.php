<?php
// VERSION VULNÉRABLE — uniquement pour le TP en local.
require 'db.php';

$version = 'vulnerable';
$titre = 'Connexion (version vulnérable)';
$message = '';
$succes = false;
$requete = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    // Vulnérabilité volontaire : les données sont concaténées dans SQL.
    $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$pass'";
    $requete = $sql;

    try {
        $user = $pdo->query($sql)->fetch();
        if ($user) {
            $succes = true;
            $message = 'Bienvenue ' . $user['login'];
        } else {
            $message = 'Identifiants incorrects';
        }
    } catch (PDOException $ex) {
        $message = 'Erreur SQL : ' . $ex->getMessage();
    }
}

require 'vue_login.php';
