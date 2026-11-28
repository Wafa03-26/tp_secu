<?php
// À exécuter UNE SEULE FOIS après avoir créé les utilisateurs en SQL.
// Convertit les mots de passe en clair en hashes password_hash().
require 'db.php';

$users = $pdo->query('SELECT id, password FROM users')->fetchAll();
$nb = 0;

foreach ($users as $user) {
    // Évite de rehacher une valeur qui ressemble déjà à un hash.
    if (password_get_info($user['password'])['algo'] === null) {
        $hash = password_hash($user['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        $stmt->execute([
            ':password' => $hash,
            ':id' => $user['id']
        ]);
        $nb++;
    }
}

echo '<h2>Initialisation terminée</h2>';
echo '<p>Nombre de mots de passe convertis : ' . (int)$nb . '</p>';
echo '<p>Supprimez init_hash.php du dossier après cette opération.</p>';
echo '<p><a href="login_secure.php">Ouvrir la page sécurisée</a></p>';
