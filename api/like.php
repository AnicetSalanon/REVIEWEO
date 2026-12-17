<?php
/**
 * API AJAX : ajoute ou retire le like de l'utilisateur connecté sur une critique.
 * Méthode POST, réponse JSON : { liked: bool, count: int }
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['error' => 'Méthode non autorisée']));
}
if (!is_logged_in()) {
    http_response_code(401);
    exit(json_encode(['error' => 'Connectez-vous pour liker']));
}
check_csrf();

$idCritique = (int) ($_POST['id'] ?? 0);
$idUser = (int) current_user()['id'];
if (!find_critique($idCritique)) {
    http_response_code(404);
    exit(json_encode(['error' => 'Critique introuvable']));
}

if (user_has_liked($idUser, $idCritique)) {
    db()->prepare('DELETE FROM `like` WHERE id_user = ? AND id_critique = ?')->execute([$idUser, $idCritique]);
    $liked = false;
} else {
    db()->prepare('INSERT INTO `like` (id_user, id_critique) VALUES (?, ?)')->execute([$idUser, $idCritique]);
    $liked = true;
}

$count = db()->prepare('SELECT COUNT(*) FROM `like` WHERE id_critique = ?');
$count->execute([$idCritique]);
echo json_encode(['liked' => $liked, 'count' => (int) $count->fetchColumn()]);
