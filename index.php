<?php
$pageTitle = 'Critiques de séries';
require __DIR__ . '/includes/header.php';

// Toutes les critiques : épinglées d'abord, puis les plus récentes
$critiques = db()->query(
    'SELECT cr.*, u.pseudo,
            (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = cr.id) AS nb_likes
     FROM critique cr JOIN `user` u ON u.id = cr.id_user
     ORDER BY cr.epingle DESC, cr.date_creation DESC, cr.id DESC'
)->fetchAll();
$categories = all_categories();
?>
<?php $une = $critiques[0] ?? null; // la première est épinglée s'il y en a une ?>
<section class="hero-cine mb-5" <?php if ($une): ?>style="<?= poster_style($une['serie']) ?>"<?php endif; ?>>
    <div class="hero-lights"></div>
    <div class="film-strip top"></div>
    <div class="hero-content">
        <span class="hero-kicker"><i class="bi bi-stars"></i> <?= $une && $une['epingle'] ? 'À la une' : 'Dernière critique' ?></span>
        <h1 class="hero-title">Séries et films,<br><span class="text-gradient">vus par vous.</span></h1>
        <?php if ($une): ?>
            <p class="hero-sub"><strong><?= e($une['serie']) ?></strong> : « <?= e($une['titre']) ?> » par <?= e($une['pseudo']) ?>
                <span class="hero-score"><i class="bi bi-star-fill"></i> <?= (int) $une['note'] ?>/10</span></p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= url('critique.php?id=' . (int) $une['id']) ?>" class="btn btn-cine btn-lg"><i class="bi bi-play-fill"></i> Lire la critique</a>
                <a href="#catalogue" class="btn btn-ghost btn-lg"><i class="bi bi-grid-3x3-gap"></i> Tout le catalogue</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="film-strip bottom"></div>
</section>

<h2 class="section-title" id="catalogue"><i class="bi bi-collection-play"></i> Le catalogue des critiques</h2>
<!-- Filtres : appliqués en JavaScript, sans recharger la page -->
<form id="filters" class="row g-2 mb-4 filters-bar reveal" onsubmit="return false;">
    <div class="col-md-4">
        <input type="search" id="f-search" class="form-control" placeholder="Rechercher une série, un titre, un auteur…">
    </div>
    <div class="col-md-3">
        <select id="f-categorie" class="form-select">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>"><?= e($cat['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select id="f-note" class="form-select">
            <option value="0">Toutes les notes</option>
            <option value="5">5/10 et plus</option>
            <option value="7">7/10 et plus</option>
            <option value="9">9/10 et plus</option>
        </select>
    </div>
    <div class="col-md-3">
        <select id="f-tri" class="form-select">
            <option value="defaut">Épinglées puis récentes</option>
            <option value="date">Plus récentes</option>
            <option value="note">Mieux notées</option>
            <option value="likes">Plus aimées</option>
        </select>
    </div>
</form>

<div class="row g-4" id="critiques-list">
    <?php foreach ($critiques as $c):
        $cats = critique_categories((int) $c['id']);
        include __DIR__ . '/includes/critique_card.php';
    endforeach; ?>
</div>
<p id="no-result" class="text-center text-muted mt-4 <?= $critiques ? 'd-none' : '' ?>">Aucune critique ne correspond à votre recherche.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
