<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- Affichage ---------- */

/** Échappe une valeur pour l'afficher en HTML (protection XSS). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function role_label(int $role): string
{
    return [ROLE_USER => 'Utilisateur', ROLE_CRITIQUE => 'Critique', ROLE_ADMIN => 'Administrateur'][$role] ?? 'Inconnu';
}

/* ---------- Messages flash ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/* ---------- Authentification et rôles ---------- */

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function has_role(int $minRole): bool
{
    return is_logged_in() && (int) current_user()['role'] >= $minRole;
}

/** Bloque l'accès à une page si le rôle est insuffisant. */
function require_role(int $minRole): void
{
    if (!is_logged_in()) {
        flash('warning', 'Veuillez vous connecter pour accéder à cette page.');
        redirect('login.php');
    }
    if (!has_role($minRole)) {
        http_response_code(403);
        flash('danger', "Accès refusé : droits insuffisants.");
        redirect('index.php');
    }
}

/* ---------- Protection CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function check_csrf(): void
{
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) { // appel AJAX : réponse JSON
            header('Content-Type: application/json; charset=utf-8');
            exit(json_encode(['error' => 'Jeton de sécurité invalide. Rechargez la page.']));
        }
        exit('Jeton de sécurité invalide. Rechargez la page.');
    }
}

/* ---------- Données ---------- */

function all_categories(): array
{
    return db()->query('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();
}

/** Catégories d'une critique, sous forme de tableau [id => nom]. */
function critique_categories(int $idCritique): array
{
    $stmt = db()->prepare(
        'SELECT c.id, c.nom FROM categorie c
         JOIN critique_categorie cc ON cc.id_categorie = c.id
         WHERE cc.id_critique = ? ORDER BY c.nom'
    );
    $stmt->execute([$idCritique]);
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

function find_critique(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT cr.*, u.pseudo,
                (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = cr.id) AS nb_likes
         FROM critique cr JOIN `user` u ON u.id = cr.id_user
         WHERE cr.id = ?'
    );
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function user_has_liked(int $idUser, int $idCritique): bool
{
    $stmt = db()->prepare('SELECT 1 FROM `like` WHERE id_user = ? AND id_critique = ?');
    $stmt->execute([$idUser, $idCritique]);
    return (bool) $stmt->fetchColumn();
}

/** Un critique peut modifier ses critiques, un admin peut tout modifier. */
function can_edit_critique(array $critique): bool
{
    if (!is_logged_in()) {
        return false;
    }
    return has_role(ROLE_ADMIN) || (has_role(ROLE_CRITIQUE) && (int) $critique['id_user'] === (int) current_user()['id']);
}

function excerpt(string $text, int $length = 160): string
{
    $text = trim($text);
    return mb_strlen($text) > $length ? mb_substr($text, 0, $length) . '…' : $text;
}

/* ---------- Design : affiches générées ---------- */

/**
 * Teinte stable (0-359) calculée à partir du nom de la série :
 * chaque série a toujours la même couleur d'affiche.
 */
function poster_hue(string $serie): int
{
    return crc32(mb_strtolower(trim($serie))) % 360;
}

/** Style CSS inline de l'affiche (variable --h utilisée dans style.css). */
function poster_style(string $serie): string
{
    return '--h:' . poster_hue($serie) . ';';
}

/** Initiales affichées en grand sur l'affiche (ex. "Breaking Bad" => "BB"). */
function poster_initials(string $serie): string
{
    $words = preg_split('/\s+/u', trim($serie));
    $initials = '';
    foreach ($words as $w) {
        if ($w !== '' && mb_strlen($initials) < 2) {
            $initials .= mb_strtoupper(mb_substr($w, 0, 1));
        }
    }
    return $initials;
}
