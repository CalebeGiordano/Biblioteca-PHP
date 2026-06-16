<?php
/**
 * header.php
 * Cabeçalho HTML e menu de navegação do sistema.
 *
 * Variável esperada: $tituloPagina (string)
 */
if (!isset($tituloPagina)) {
    $tituloPagina = 'Biblioteca';
}

$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($tituloPagina) ?> | Sistema de Biblioteca</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topo">
        <div class="container topo-conteudo">
            <a href="dashboard.php" class="logo">
                <span class="logo-icone">📚</span>
                <span class="logo-texto">Biblioteca Acadêmica</span>
            </a>

            <?php if (usuarioLogado()): ?>
            <nav class="menu">
                <a href="dashboard.php" class="menu-link <?= $paginaAtual === 'dashboard.php' ? 'ativo' : '' ?>">
                    Dashboard
                </a>
                <a href="livros.php" class="menu-link <?= in_array($paginaAtual, ['livros.php', 'cadastrar_livro.php', 'editar_livro.php']) ? 'ativo' : '' ?>">
                    Livros
                </a>
                <a href="cadastrar_livro.php" class="menu-link <?= $paginaAtual === 'cadastrar_livro.php' ? 'ativo' : '' ?>">
                    Cadastrar
                </a>
            </nav>

            <div class="usuario-info">
                <span class="usuario-nome">Olá, <?= escapar($_SESSION['usuario_nome'] ?? 'Usuário') ?></span>
                <a href="logout.php" class="btn btn-outline btn-sm">Sair</a>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <main class="conteudo-principal">
        <div class="container">
