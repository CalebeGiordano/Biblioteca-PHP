<?php
/**
 * livros.php
 * Listagem de livros com funcionalidade de pesquisa.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

exigirLogin();

$pdo = obterConexao();
$termoBusca = obterEntrada('busca', 'GET');

// Consulta com prepared statement — proteção contra SQL Injection
if (!empty($termoBusca)) {
    $stmt = $pdo->prepare(
        'SELECT id, titulo, autor, categoria, ano_publicacao, quantidade, data_cadastro
         FROM livros
         WHERE titulo LIKE :termo
            OR autor LIKE :termo
            OR categoria LIKE :termo
         ORDER BY titulo ASC'
    );
    $stmt->execute([':termo' => '%' . $termoBusca . '%']);
} else {
    $stmt = $pdo->query(
        'SELECT id, titulo, autor, categoria, ano_publicacao, quantidade, data_cadastro
         FROM livros
         ORDER BY titulo ASC'
    );
}

$livros = $stmt->fetchAll();

$tituloPagina = 'Livros';
require_once __DIR__ . '/includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
    <div>
        <h1 class="pagina-titulo">Gerenciar Livros</h1>
        <p class="pagina-subtitulo" style="margin-bottom: 0;">
            <?= count($livros) ?> livro(s) encontrado(s)
        </p>
    </div>
    <a href="cadastrar_livro.php" class="btn btn-success">+ Novo Livro</a>
</div>

<!-- Mensagem de sucesso após operações -->
<?php if (isset($_GET['msg'])): ?>
    <div class="alerta alerta-sucesso"><?= escapar($_GET['msg']) ?></div>
<?php endif; ?>

<!-- Barra de pesquisa -->
<form method="GET" action="livros.php" class="barra-busca">
    <input
        type="text"
        name="busca"
        class="form-input"
        placeholder="Pesquisar por título, autor ou categoria..."
        value="<?= escapar($termoBusca) ?>"
    >
    <button type="submit" class="btn btn-primary">Pesquisar</button>
    <?php if (!empty($termoBusca)): ?>
        <a href="livros.php" class="btn btn-primary" style="background: var(--cinza-texto); border-color: var(--cinza-texto);">Limpar</a>
    <?php endif; ?>
</form>

<section class="secao">
    <?php if (empty($livros)): ?>
        <div class="estado-vazio">
            <div class="estado-vazio-icone">🔍</div>
            <p>
                <?php if (!empty($termoBusca)): ?>
                    Nenhum livro encontrado para "<?= escapar($termoBusca) ?>".
                <?php else: ?>
                    Nenhum livro cadastrado no sistema.
                <?php endif; ?>
            </p>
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
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livros as $livro): ?>
                    <tr>
                        <td><?= escapar((string) $livro['id']) ?></td>
                        <td><?= escapar($livro['titulo']) ?></td>
                        <td><?= escapar($livro['autor']) ?></td>
                        <td><span class="badge badge-categoria"><?= escapar($livro['categoria']) ?></span></td>
                        <td><?= escapar((string) $livro['ano_publicacao']) ?></td>
                        <td><?= escapar((string) $livro['quantidade']) ?></td>
                        <td>
                            <div class="acoes-tabela">
                                <a href="editar_livro.php?id=<?= (int) $livro['id'] ?>" class="btn btn-primary btn-xs">Editar</a>
                                <a href="excluir_livro.php?id=<?= (int) $livro['id'] ?>" class="btn btn-danger btn-xs">Excluir</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
