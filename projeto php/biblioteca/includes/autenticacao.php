<?php
/**
 * autenticacao.php
 * Gerencia sessões e controle de acesso às páginas protegidas.
 */

// Inicia a sessão apenas se ainda não estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica se o usuário está autenticado.
 *
 * @return bool
 */
function usuarioLogado(): bool
{
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

/**
 * Redireciona para login se o usuário não estiver autenticado.
 */
function exigirLogin(): void
{
    if (!usuarioLogado()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Redireciona para dashboard se o usuário já estiver logado.
 * Utilizado em páginas públicas como login e cadastro.
 */
function redirecionarSeLogado(): void
{
    if (usuarioLogado()) {
        header('Location: dashboard.php');
        exit;
    }
}

/**
 * Sanitiza uma string para exibição segura no HTML.
 *
 * @param string|null $valor
 * @return string
 */
function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitiza entrada de texto recebida via POST ou GET.
 *
 * @param string $chave
 * @param string $metodo POST ou GET
 * @return string
 */
function obterEntrada(string $chave, string $metodo = 'POST'): string
{
    $tipo = ($metodo === 'GET') ? INPUT_GET : INPUT_POST;
    $valor = filter_input($tipo, $chave, FILTER_UNSAFE_RAW);

    if ($valor === null || $valor === false) {
        return '';
    }

    return trim($valor);
}
