<?php
require_once __DIR__ . '/includes/functions.php';

$critique = find_critique((int) ($_GET['id'] ?? 0));
if (!$critique) {
    http_response_code(404);
    flash('warning', 'Cette critique n\'existe pas.');
    redirect('index.php');
}
$cats = critique_categories((int) $critique['id']);
$liked = is_logged_in() && user_has_liked((int) current_user()['id'], (int) $critique['id']);

$pageTitle = $critique['titre'];
require __DIR__ . '/includes/header.php';
?>
<a href="<?= url('index.php') ?>" class="btn btn-link px-0 mb-3"><i class="bi bi-arrow-left"></i> Retour aux critiques</a>

<article class="critique-page">
    <header class="backdrop" style="<?= poster_style($critique['serie']) ?>">
        <div class="poster poster-lg" style="<?= poster_style($critique['serie']) ?>">
            <span class="poster-initials"><?= e(poster_initials($critique['serie'])) ?></span>
            <span class="poster-title"><?= e($critique['serie']) ?></span>
        </div>
        <div class="backdrop-info">
            <?php if ($critique['epingle']): ?>
                <span class="ribbon static"><i class="bi bi-pin-angle-fill"></i> À l'affiche</span>
            <?php endif; ?>
            <h5 class="text-uppercase letter-wide mb-1"><?= e($critique['serie']) ?></h5>
            <h1 class="display-6 fw-bold"><?= e($critique['titre']) ?></h1>
            <p class="mb-3 opacity-75">par <strong><?= e($critique['pseudo']) ?></strong>
                le <?= date('d/m/Y', strtotime($critique['date_creation'])) ?></p>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="score score-lg" style="--p:<?= (int) $critique['note'] * 10 ?>"><?= (int) $critique['note'] ?></span>
                <div class="genres">
                    <?php foreach ($cats as $nom): ?><span><?= e($nom) ?></span><?php endforeach; ?>
                </div>
            </div>
        </div>
    </header>
    <div class="critique-body reveal">
<div class="critique-contenu"><?= nl2br(e($critique['contenu'])) ?></div>

        <hr class="my-4 opacity-25">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <?php if (is_logged_in()): ?>
                <button class="btn <?= $liked ? 'btn-danger' : 'btn-outline-danger' ?> btn-like"
                        data-id="<?= (int) $critique['id'] ?>">
                    <i class="bi <?= $liked ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                    <span class="like-count"><?= (int) $critique['nb_likes'] ?></span>
                </button>
            <?php else: ?>
                <span class="text-muted"><i class="bi bi-heart-fill text-danger"></i> <?= (int) $critique['nb_likes'] ?>
                    &middot; <a href="<?= url('login.php') ?>">Connectez-vous</a> pour liker</span>
            <?php endif; ?>

            <?php if (can_edit_critique($critique)): ?>
                <a href="<?= url('critique_form.php?id=' . (int) $critique['id']) ?>" class="btn btn-outline-primary ms-auto">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
                <form method="post" action="<?= url('critique_delete.php') ?>" class="d-inline"
                      onsubmit="return confirm('Supprimer définitivement cette critique ?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $critique['id'] ?>">
                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
