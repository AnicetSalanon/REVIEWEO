<?php
require_once __DIR__ . '/../includes/functions.php';
require_role(ROLE_ADMIN);
$me = (int) current_user()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id === $me) {
        flash('warning', 'Vous ne pouvez pas modifier ou supprimer votre propre compte ici.');
    } elseif ($action === 'role') {
        $role = (int) ($_POST['role'] ?? 0);
        if (in_array($role, [ROLE_USER, ROLE_CRITIQUE, ROLE_ADMIN], true)) {
            db()->prepare('UPDATE `user` SET role = ? WHERE id = ?')->execute([$role, $id]);
            flash('success', 'Rôle mis à jour.');
        }
    } elseif ($action === 'delete') {
        // Ses critiques et likes sont supprimés en cascade
        db()->prepare('DELETE FROM `user` WHERE id = ?')->execute([$id]);
        flash('success', 'Utilisateur supprimé.');
    }
    redirect('admin/users.php');
}

$users = db()->query(
    'SELECT u.id, u.pseudo, u.email, u.role, COUNT(c.id) AS nb_critiques
     FROM `user` u LEFT JOIN critique c ON c.id_user = u.id
     GROUP BY u.id ORDER BY u.role DESC, u.pseudo'
)->fetchAll();

$pageTitle = 'Gestion des utilisateurs';
require __DIR__ . '/../includes/header.php';
?>
<a href="<?= url('admin/index.php') ?>" class="btn btn-link px-0"><i class="bi bi-arrow-left"></i> Administration</a>
<h1 class="h3 mb-3">Utilisateurs</h1>
<div class="table-responsive">
<table class="table table-hover align-middle bg-white shadow-sm">
    <thead class="table-dark"><tr><th>Pseudo</th><th>E-mail</th><th>Critiques</th><th>Rôle</th><th class="text-end">Suppression</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= e($u['pseudo']) ?><?= (int) $u['id'] === $me ? ' <span class="badge bg-info">vous</span>' : '' ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= (int) $u['nb_critiques'] ?></td>
            <td>
                <?php if ((int) $u['id'] === $me): ?>
                    <?= role_label((int) $u['role']) ?>
                <?php else: ?>
                <form method="post" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <input type="hidden" name="action" value="role">
                    <select name="role" class="form-select form-select-sm w-auto">
                        <?php foreach ([ROLE_USER, ROLE_CRITIQUE, ROLE_ADMIN] as $r): ?>
                            <option value="<?= $r ?>" <?= (int) $u['role'] === $r ? 'selected' : '' ?>><?= role_label($r) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm btn-outline-dark">OK</button>
                </form>
                <?php endif; ?>
            </td>
            <td class="text-end">
                <?php if ((int) $u['id'] !== $me): ?>
                <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cet utilisateur et toutes ses critiques ?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <input type="hidden" name="action" value="delete">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
