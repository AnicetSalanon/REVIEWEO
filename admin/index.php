<?php
require_once __DIR__ . '/../includes/functions.php';
require_role(ROLE_ADMIN);

$stats = db()->query(
    'SELECT (SELECT COUNT(*) FROM `user`) AS users,
            (SELECT COUNT(*) FROM `user` WHERE role = 2) AS critiques_users,
            (SELECT COUNT(*) FROM critique) AS critiques,
            (SELECT COUNT(*) FROM `like`) AS likes'
)->fetch();
$top = db()->query(
    'SELECT cr.id, cr.titre, cr.serie, COUNT(l.id_user) AS nb
     FROM critique cr LEFT JOIN `like` l ON l.id_critique = cr.id
     GROUP BY cr.id ORDER BY nb DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Administration';
require __DIR__ . '/../includes/header.php';
?>
<h1 class="h3 mb-4">Administration</h1>
<div class="row g-3 mb-4">
    <?php foreach ([['users', 'utilisateurs', 'people'], ['critiques_users', 'critiques (rédacteurs)', 'pen'], ['critiques', 'critiques publiées', 'card-text'], ['likes', 'likes', 'heart']] as [$k, $label, $icon]): ?>
        <div class="col-6 col-md-3 stat-card"><div class="card text-center shadow-sm"><div class="card-body">
            <i class="bi bi-<?= $icon ?> fs-3"></i>
            <div class="display-6 fw-bold count-up"><?= (int) $stats[$k] ?></div><div class="text-muted small"><?= $label ?></div>
        </div></div></div>
    <?php endforeach; ?>
</div>
<div class="d-flex gap-2 mb-4">
    <a href="<?= url('admin/users.php') ?>" class="btn btn-dark"><i class="bi bi-people"></i> Gérer les utilisateurs</a>
    <a href="<?= url('admin/critiques.php') ?>" class="btn btn-dark"><i class="bi bi-card-text"></i> Gérer les critiques</a>
</div>
<h2 class="h5">Critiques les plus aimées</h2>
<ul class="list-group shadow-sm">
    <?php foreach ($top as $t): ?>
        <li class="list-group-item d-flex justify-content-between">
            <a href="<?= url('critique.php?id=' . (int) $t['id']) ?>"><?= e($t['serie']) ?> : <?= e($t['titre']) ?></a>
            <span><i class="bi bi-heart-fill text-danger"></i> <?= (int) $t['nb'] ?></span>
        </li>
    <?php endforeach; ?>
</ul>
<?php require __DIR__ . '/../includes/footer.php'; ?>
