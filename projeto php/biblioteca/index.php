<?php
/**
 * index.php
 * Página inicial — redireciona conforme status de autenticação.
 */

require_once __DIR__ . '/includes/autenticacao.php';

if (usuarioLogado()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}

exit;
