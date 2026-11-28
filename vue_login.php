<?php
// Affichage uniquement. Les variables sont définies par login.php / login_secure.php.
function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$icone = ($version === 'vulnerable') ? 'bi-unlock-fill' : 'bi-shield-lock-fill';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titre) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="page-login version-<?= h($version) ?>">
<main class="carte-login card shadow-lg">
    <div class="card-body p-4 p-md-5">
        <header class="text-center mb-4">
            <div class="logo-login mx-auto mb-3"><i class="bi <?= $icone ?>"></i></div>
            <h1 class="h4 fw-bold mb-1"><?= h($titre) ?></h1>
            <p class="text-muted small mb-0">TP Sécurité PHP — Injection SQL</p>
        </header>

        <?php if ($message !== ''): ?>
            <div class="alert <?= $succes ? 'alert-success' : 'alert-danger' ?> d-flex align-items-start gap-2" role="alert">
                <i class="bi <?= $succes ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
                <span><?= h($message) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" id="form-login" novalidate>
            <div class="mb-3">
                <label for="login" class="form-label">Login</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="login" name="login"
                           maxlength="50" autocomplete="username">
                </div>
                <div class="invalid-feedback" id="erreur-login">Saisissez votre login.</div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button" id="voir-mdp"
                            aria-label="Afficher ou masquer le mot de passe">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="invalid-feedback" id="erreur-password">Saisissez votre mot de passe.</div>
            </div>

            <button type="submit" class="btn btn-principal w-100 py-2" id="btn-connexion">
                <span class="spinner-border spinner-border-sm d-none me-2" aria-hidden="true"></span>
                Se connecter
            </button>
        </form>

        <?php if ($requete !== ''): ?>
            <div class="mt-4">
                <p class="small fw-semibold text-muted mb-1">
                    <i class="bi bi-database"></i> Requête envoyée à MySQL :
                </p>
                <pre class="requete-sql"><?= h($requete) ?></pre>
            </div>
        <?php endif; ?>

        <p class="text-center small text-muted mt-4 mb-0">
            Version :
            <span class="badge <?= $version === 'vulnerable' ? 'text-bg-danger' : 'text-bg-success' ?>">
                <?= $version === 'vulnerable' ? 'vulnérable' : 'sécurisée' ?>
            </span>
        </p>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
