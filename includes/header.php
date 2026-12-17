<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'REVIEWEO';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title><?= e($pageTitle) ?> | REVIEWEO</title>
    <link href="<?= url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<div class="page-loader"><div class="reel"></div></div>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top glass-nav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('index.php') ?>"><i class="bi bi-film brand-icon"></i> REVIEW<span class="brand-accent">EO</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= url('index.php') ?>">Critiques</a></li>
                <?php if (has_role(ROLE_CRITIQUE)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('dashboard.php') ?>">Mon tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('critique_form.php') ?>">Écrire une critique</a></li>
                <?php endif; ?>
                <?php if (has_role(ROLE_ADMIN)): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?= url('admin/index.php') ?>">Administration</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if ($user): ?>
                    <li class="nav-item"><span class="navbar-text me-3">
                        <i class="bi bi-person-circle"></i> <?= e($user['pseudo']) ?>
                        <span class="badge badge-role"><?= role_label((int) $user['role']) ?></span>
                    </span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('logout.php') ?>">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url('login.php') ?>">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-cine btn-sm ms-lg-2 mt-1" href="<?= url('register.php') ?>">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4 flex-grow-1">
<?php foreach (get_flashes() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show">
        <?= e($f['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endforeach; ?>
