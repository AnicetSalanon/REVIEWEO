<?php
/** Carte "affiche" d'une critique dans le listing. Attend $c (critique) et $cats (catégories). */
?>
<div class="col-sm-6 col-lg-4 col-xl-3 critique-item reveal"
     data-titre="<?= e(mb_strtolower($c['titre'] . ' ' . $c['serie'] . ' ' . $c['pseudo'])) ?>"
     data-categories="<?= e(implode(',', array_keys($cats))) ?>"
     data-note="<?= (int) $c['note'] ?>"
     data-date="<?= e($c['date_creation']) ?>"
     data-likes="<?= (int) $c['nb_likes'] ?>">
    <a href="<?= url('critique.php?id=' . (int) $c['id']) ?>" class="movie-card <?= $c['epingle'] ? 'is-pinned' : '' ?>">
        <div class="poster" style="<?= poster_style($c['serie']) ?>">
            <span class="poster-initials"><?= e(poster_initials($c['serie'])) ?></span>
            <span class="poster-title"><?= e($c['serie']) ?></span>
            <?php if ($c['epingle']): ?>
                <span class="ribbon"><i class="bi bi-pin-angle-fill"></i> À l'affiche</span>
            <?php endif; ?>
            <span class="score" style="--p:<?= (int) $c['note'] * 10 ?>"><?= (int) $c['note'] ?></span>
            <span class="play"><i class="bi bi-play-circle-fill"></i></span>
        </div>
        <div class="movie-body">
            <h3 class="movie-title"><?= e($c['titre']) ?></h3>
            <div class="genres">
                <?php foreach ($cats as $nom): ?><span><?= e($nom) ?></span><?php endforeach; ?>
            </div>
            <p class="movie-excerpt"><?= e(excerpt($c['contenu'], 110)) ?></p>
            <div class="movie-meta">
                <span><i class="bi bi-person"></i> <?= e($c['pseudo']) ?> · <?= date('d/m/Y', strtotime($c['date_creation'])) ?></span>
                <span class="likes"><i class="bi bi-heart-fill"></i> <?= (int) $c['nb_likes'] ?></span>
            </div>
        </div>
    </a>
</div>
