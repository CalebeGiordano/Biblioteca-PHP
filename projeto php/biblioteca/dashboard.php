<?php
/**
 * dashboard.php
 * Painel principal com estatísticas e últimos livros cadastrados.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

exigirLogin();

$pdo = obterConexao();

// Total de livros cadastrados
$stmtLivros = $pdo->query('SELECT COUNT(*) AS total FROM livros');
$totalLivros = (int) $stmtLivros->fetch()['total'];

// Total de usuários cadastrados
$stmtUsuarios = $pdo->query('SELECT COUNT(*) AS total FROM usuarios');
$totalUsuarios = (int) $stmtUsuarios->fetch()['total'];

// Soma da quantidade disponível de todos os livros
$stmtEstoque = $pdo->query('SELECT COALESCE(SUM(quantidade), 0) AS total FROM livros');
$totalEstoque = (int) $stmtEstoque->fetch()['total'];

// Últimos 5 livros adicionados
$stmtRecentes = $pdo->query(
    'SELECT id, titulo, autor, categoria, ano_publicacao, quantidade, data_cadastro
     FROM livros
     ORDER BY data_cadastro DESC
     LIMIT 5'
);
$livrosRecentes = $stmtRecentes->fetchAll();

$tituloPagina = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="pagina-titulo">Dashboard</h1>
<p class="pagina-subtitulo">Visão geral do sistema de biblioteca</p>

<!-- Cards com estatísticas -->
<div class="cards-grid">
    <div class="card card-azul">
        <div class="card-icone">📖</div>
        <p class="card-titulo">Total de Livros</p>
        <p class="card-valor"><?= $totalLivros ?></p>
    </div>

    <div class="card card-verde">
        <div class="card-icone">👥</div>
        <p class="card-titulo">Usuários Cadastrados</p>
        <p class="card-valor"><?= $totalUsuarios ?></p>
    </div>

    <div class="card card-amarelo">
        <div class="card-icone">📦</div>
        <p class="card-titulo">Exemplares Disponíveis</p>
        <p class="card-valor"><?= $totalEstoque ?></p>
    </div>
</div>

<!-- Tabela dos últimos livros -->
<section class="secao">
    <h2 class="secao-titulo">Últimos Livros Adicionados</h2>

    <?php if (empty($livrosRecentes)): ?>
        <div class="estado-vazio">
            <div class="estado-vazio-icone">📭</div>
            <p>Nenhum livro cadastrado ainda.</p>
            <a href="cadastrar_livro.php" class="btn btn-primary" style="margin-top: 15px;">Cadastrar primeiro livro</a>
        </div>
    <?php else: ?>
        <div class="tabela-wrapper">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoria</th>
                        <th>Ano</th>
                        <th>Qtd.</th>
                        <th>Cadastro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livrosRecentes as $livro): ?>
                    <tr>
                        <td><?= escapar((string) $livro['id']) ?></td>
                        <td><?= escapar($livro['titulo']) ?></td>
                        <td><?= escapar($livro['autor']) ?></td>
                        <td><span class="badge badge-categoria"><?= escapar($livro['categoria']) ?></span></td>
                        <td><?= escapar((string) $livro['ano_publicacao']) ?></td>
                        <td><?= escapar((string) $livro['quantidade']) ?></td>
                        <td><?= escapar(date('d/m/Y', strtotime($livro['data_cadastro']))) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            <a href="livros.php" class="btn btn-primary">Ver todos os livros</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
