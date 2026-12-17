<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');

$errors = [];
$pseudo = trim($_POST['pseudo'] ?? '');
$email  = trim($_POST['email'] ?? '');
// Un visiteur choisit d'être simple utilisateur ou critique (jamais admin)
$role   = (int) ($_POST['role'] ?? ROLE_USER) === ROLE_CRITIQUE ? ROLE_CRITIQUE : ROLE_USER;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 50) $errors[] = 'Le pseudo doit contenir entre 3 et 50 caractères.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))         $errors[] = 'Adresse e-mail invalide.';
    if (strlen($password) < 8)                              $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($password !== $confirm)                             $errors[] = 'Les deux mots de passe ne correspondent pas.';

    if (!$errors) {
        $stmt = db()->prepare('SELECT pseudo, email FROM `user` WHERE pseudo = ? OR email = ?');
        $stmt->execute([$pseudo, $email]);
        foreach ($stmt->fetchAll() as $row) {
            if (strcasecmp($row['pseudo'], $pseudo) === 0) $errors[] = 'Ce pseudo est déjà utilisé.';
            if (strcasecmp($row['email'], $email) === 0)   $errors[] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO `user` (pseudo, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$pseudo, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) db()->lastInsertId(), 'pseudo' => $pseudo, 'role' => $role];
        flash('success', 'Bienvenue sur REVIEWEO, ' . $pseudo . ' !');
        redirect('index.php');
    }
}

$pageTitle = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h1 class="h3 mb-3">Créer un compte</h1>
            <?php if ($errors): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label" for="pseudo">Pseudo</label>
                    <input class="form-control" id="pseudo" name="pseudo" value="<?= e($pseudo) ?>" required></div>
                <div class="mb-3"><label class="form-label" for="email">E-mail</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required></div>
                <div class="mb-3"><label class="form-label" for="password">Mot de passe (8 caractères min.)</label>
                    <input class="form-control" type="password" id="password" name="password" required></div>
                <div class="mb-3"><label class="form-label" for="password_confirm">Confirmer le mot de passe</label>
                    <input class="form-control" type="password" id="password_confirm" name="password_confirm" required></div>
                <div class="mb-3">
                    <label class="form-label d-block">Type de compte</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="role" id="r1" value="1" <?= $role === ROLE_USER ? 'checked' : '' ?>>
                        <label class="form-check-label" for="r1">Lecteur</label></div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="role" id="r2" value="2" <?= $role === ROLE_CRITIQUE ? 'checked' : '' ?>>
                        <label class="form-check-label" for="r2">Critique (je publie des avis)</label></div>
                </div>
                <button class="btn btn-dark w-100">S'inscrire</button>
            </form>
            <p class="mt-3 mb-0 small text-center">Déjà inscrit ? <a href="<?= url('login.php') ?>">Se connecter</a></p>
        </div></div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
