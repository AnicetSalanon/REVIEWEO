<?php
require_once __DIR__ . '/includes/functions.php';
require_role(ROLE_CRITIQUE);

$uid = (int) current_user()['id'];
$stmt = db()->prepare(
    'SELECT cr.*, (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = cr.id) AS nb_likes
     FROM critique cr WHERE cr.id_user = ? ORDER BY cr.date_creation DESC, cr.id DESC'
);
$stmt->execute([$uid]);
$mesCritiques = $stmt->fetchAll();

$nb       = count($mesCritiques);
$likes    = array_sum(array_column($mesCritiques, 'nb_likes'));
$moyenne  = $nb ? round(array_sum(array_column($mesCritiques, 'note')) / $nb, 1) : 0;

$pageTitle = 'Mon tableau de bord';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Mon tableau de bord</h1>
    <a href="<?= url('critique_form.php') ?>" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Nouvelle critique</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 stat-card"><div class="card text-center shadow-sm"><div class="card-body">
        <div class="display-6 fw-bold count-up"><?= $nb ?></div><div class="text-muted">critiques publiées</div></div></div></div>
    <div class="col-md-4 stat-card"><div class="card text-center shadow-sm"><div class="card-body">
        <div class="display-6 fw-bold count-up"><?= (int) $likes ?></div><div class="text-muted">likes reçus</div></div></div></div>
    <div class="col-md-4 stat-card"><div class="card text-center shadow-sm"><div class="card-body">
        <div class="display-6 fw-bold count-up"><?= $moyenne ?></div><div class="text-muted">note moyenne donnée</div></div></div></div>
</div>

<?php if (!$mesCritiques): ?>
    <p class="text-muted">Vous n'avez encore rien publié. Lancez-vous !</p>
<?php else: ?>
<div class="table-responsive">
<table class="table table-hover align-middle bg-white shadow-sm">
    <thead class="table-dark"><tr><th>Série</th><th>Titre</th><th>Note</th><th>Likes</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($mesCritiques as $c): ?>
        <tr>
            <td><?= e($c['serie']) ?></td>
            <td><a href="<?= url('critique.php?id=' . (int) $c['id']) ?>"><?= e($c['titre']) ?></a></td>
            <td><?= (int) $c['note'] ?>/10</td>
            <td><?= (int) $c['nb_likes'] ?></td>
            <td><?= date('d/m/Y', strtotime($c['date_creation'])) ?></td>
            <td class="text-end">
                <a href="<?= url('critique_form.php?id=' . (int) $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="post" action="<?= url('critique_delete.php') ?>" class="d-inline" onsubmit="return confirm('Supprimer cette critique ?');">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
