<?php
require_once __DIR__ . '/../includes/functions.php';
require_role(ROLE_ADMIN);

// Bonus : épingler / désépingler une critique
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    db()->prepare('UPDATE critique SET epingle = 1 - epingle WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
    flash('success', 'Épinglage mis à jour.');
    redirect('admin/critiques.php');
}

$critiques = db()->query(
    'SELECT cr.id, cr.titre, cr.serie, cr.note, cr.date_creation, cr.epingle, u.pseudo,
            (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = cr.id) AS nb_likes
     FROM critique cr JOIN `user` u ON u.id = cr.id_user
     ORDER BY cr.date_creation DESC, cr.id DESC'
)->fetchAll();

$pageTitle = 'Gestion des critiques';
require __DIR__ . '/../includes/header.php';
?>
<a href="<?= url('admin/index.php') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Administration</a>
<h1 class="h3 mb-3">Toutes les critiques</h1>
<div class="table-responsive">
<table class="table table-hover align-middle bg-white shadow-sm">
    <thead class="table-dark"><tr><th></th><th>Série</th><th>Titre</th><th>Auteur</th><th>Note</th><th>Likes</th><th>Date</th><th class="text-end">Modération</th></tr></thead>
    <tbody>
    <?php foreach ($critiques as $c): ?>
        <tr class="<?= $c['epingle'] ? 'table-warning' : '' ?>">
            <td>
                <form method="post">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button class="btn btn-sm <?= $c['epingle'] ? 'btn-warning' : 'btn-outline-secondary' ?>"
                            title="<?= $c['epingle'] ? 'Désépingler' : 'Épingler' ?>"><i class="bi bi-pin-angle<?= $c['epingle'] ? '-fill' : '' ?>"></i></button>
                </form>
            </td>
            <td><?= e($c['serie']) ?></td>
            <td><a href="<?= url('critique.php?id=' . (int) $c['id']) ?>"><?= e($c['titre']) ?></a></td>
            <td><?= e($c['pseudo']) ?></td>
            <td><?= (int) $c['note'] ?>/10</td>
            <td><?= (int) $c['nb_likes'] ?></td>
            <td><?= date('d/m/Y', strtotime($c['date_creation'])) ?></td>
            <td class="text-end text-nowrap">
                <a href="<?= url('critique_form.php?id=' . (int) $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="post" action="<?= url('critique_delete.php') ?>" class="d-inline" onsubmit="return confirm('Supprimer cette critique ?');">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="back" value="admin">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
