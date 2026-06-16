<?php
/**
 * logout.php
 * Encerra a sessão do usuário e redireciona para login.
 */

require_once __DIR__ . '/includes/autenticacao.php';

// Limpa todas as variáveis de sessão
$_SESSION = [];

// Remove cookie de sessão, se existir
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: login.php');
exit;
