<?php
require_once __DIR__ . '/includes/functions.php';
require_role(ROLE_CRITIQUE);

$id = (int) ($_GET['id'] ?? 0);
$critique = $id ? find_critique($id) : null;

if ($id && (!$critique || !can_edit_critique($critique))) {
    flash('danger', 'Vous ne pouvez pas modifier cette critique.');
    redirect('dashboard.php');
}

$data = [
    'titre'   => $critique['titre'] ?? '',
    'serie'   => $critique['serie'] ?? '',
    'contenu' => $critique['contenu'] ?? '',
    'note'    => $critique['note'] ?? 5,
];
$selectedCats = $critique ? array_keys(critique_categories($id)) : [];
$categories = all_categories();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $data['titre']   = trim($_POST['titre'] ?? '');
    $data['serie']   = trim($_POST['serie'] ?? '');
    $data['contenu'] = trim($_POST['contenu'] ?? '');
    $data['note']    = (int) ($_POST['note'] ?? -1);
    $validIds        = array_column($categories, 'id');
    $selectedCats    = array_values(array_intersect(array_map('intval', $_POST['categories'] ?? []), $validIds));

    if ($data['titre'] === '' || mb_strlen($data['titre']) > 150) $errors[] = 'Le titre est obligatoire (150 caractères max).';
    if ($data['serie'] === '' || mb_strlen($data['serie']) > 150) $errors[] = 'Le nom de la série est obligatoire.';
    if (mb_strlen($data['contenu']) < 20)                          $errors[] = 'La critique doit contenir au moins 20 caractères.';
    if ($data['note'] < 0 || $data['note'] > 10)                   $errors[] = 'La note doit être comprise entre 0 et 10.';
    if (!$selectedCats)                                            $errors[] = 'Choisissez au moins une catégorie.';

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction(); // critique + catégories enregistrées ensemble
        if ($critique) {
            $pdo->prepare('UPDATE critique SET titre = ?, serie = ?, contenu = ?, note = ? WHERE id = ?')
                ->execute([$data['titre'], $data['serie'], $data['contenu'], $data['note'], $id]);
            $pdo->prepare('DELETE FROM critique_categorie WHERE id_critique = ?')->execute([$id]);
        } else {
            $pdo->prepare('INSERT INTO critique (titre, serie, contenu, note, date_creation, id_user) VALUES (?, ?, ?, ?, CURDATE(), ?)')
                ->execute([$data['titre'], $data['serie'], $data['contenu'], $data['note'], current_user()['id']]);
            $id = (int) $pdo->lastInsertId();
        }
        $ins = $pdo->prepare('INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)');
        foreach ($selectedCats as $catId) {
            $ins->execute([$id, $catId]);
        }
        $pdo->commit();

        flash('success', $critique ? 'Critique modifiée.' : 'Critique publiée !');
        redirect('critique.php?id=' . $id);
    }
}

$pageTitle = $critique ? 'Modifier la critique' : 'Nouvelle critique';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
        <?php if ($errors): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" class="card card-body shadow-sm">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="serie">Série</label>
                    <input class="form-control" id="serie" name="serie" maxlength="150" value="<?= e($data['serie']) ?>" required></div>
                <div class="col-md-6"><label class="form-label" for="titre">Titre de la critique</label>
                    <input class="form-control" id="titre" name="titre" maxlength="150" value="<?= e($data['titre']) ?>" required></div>
                <div class="col-12">
                    <label class="form-label" for="note">Note : <strong id="note-value"><?= (int) $data['note'] ?></strong>/10</label>
                    <input type="range" class="form-range" id="note" name="note" min="0" max="10" value="<?= (int) $data['note'] ?>">
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Catégories</label>
                    <?php foreach ($categories as $cat): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="categories[]" id="cat<?= (int) $cat['id'] ?>"
                                   value="<?= (int) $cat['id'] ?>" <?= in_array((int) $cat['id'], $selectedCats, true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="cat<?= (int) $cat['id'] ?>"><?= e($cat['nom']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-12"><label class="form-label" for="contenu">Votre critique</label>
                    <textarea class="form-control" id="contenu" name="contenu" rows="10" required><?= e($data['contenu']) ?></textarea>
                    <div class="form-text"><span id="contenu-count">0</span> caractères</div></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-dark"><?= $critique ? 'Enregistrer' : 'Publier' ?></button>
                <a href="<?= url('dashboard.php') ?>" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
