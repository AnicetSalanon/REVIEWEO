<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('index.php');

$error = null;
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $stmt = db()->prepare('SELECT id, pseudo, password, role FROM `user` WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true); // évite la fixation de session
        $_SESSION['user'] = ['id' => (int) $user['id'], 'pseudo' => $user['pseudo'], 'role' => (int) $user['role']];
        flash('success', 'Bon retour, ' . $user['pseudo'] . ' !');
        redirect('index.php');
    }
    $error = 'E-mail ou mot de passe incorrect.';
}

$pageTitle = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h1 class="h3 mb-3">Connexion</h1>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label" for="email">E-mail</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus></div>
                <div class="mb-3"><label class="form-label" for="password">Mot de passe</label>
                    <input class="form-control" type="password" id="password" name="password" required></div>
                <button class="btn btn-dark w-100">Se connecter</button>
            </form>
            <p class="mt-3 mb-0 small text-center">Pas encore de compte ? <a href="<?= url('register.php') ?>">S'inscrire</a></p>
        </div></div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
