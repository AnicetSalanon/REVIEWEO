<?php
// Paramètres de connexion à MySQL (valeurs par défaut de WAMP)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'revieweo');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

// URL de base de l'application, détectée automatiquement :
// le site marche quel que soit le nom du dossier dans www/ (revieweo, revieweo-main, projet...)
function detect_base_url(): string
{
    if (getenv('BASE_URL') !== false) {
        return getenv('BASE_URL');
    }
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $appDir  = realpath(__DIR__ . '/..') ?: '';
    $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
    $appDir  = rtrim(str_replace('\\', '/', $appDir), '/');
    if ($docRoot !== '' && stripos($appDir, $docRoot) === 0) {
        return substr($appDir, strlen($docRoot)); // ex. "/revieweo"
    }
    return '/revieweo';
}
define('BASE_URL', detect_base_url());

// Rôles
define('ROLE_USER', 1);
define('ROLE_CRITIQUE', 2);
define('ROLE_ADMIN', 3);
