<?php
require_once __DIR__ . '/includes/functions.php';
require_role(ROLE_CRITIQUE);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
check_csrf();

$critique = find_critique((int) ($_POST['id'] ?? 0));
if (!$critique || !can_edit_critique($critique)) {
    flash('danger', 'Suppression impossible.');
    redirect('dashboard.php');
}

// Les likes et catégories liés sont supprimés automatiquement (ON DELETE CASCADE)
db()->prepare('DELETE FROM critique WHERE id = ?')->execute([$critique['id']]);
flash('success', 'Critique supprimée.');

$back = $_POST['back'] ?? '';
redirect($back === 'admin' ? 'admin/critiques.php' : 'dashboard.php');
