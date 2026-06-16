<?php
/**
 * excluir_livro.php
 * Exclusão de livros com confirmação antes da remoção.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

exigirLogin();

$pdo = obterConexao();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: livros.php?msg=' . urlencode('Livro não encontrado.'));
    exit;
}

// Busca o livro para exibir confirmação
$stmt = $pdo->prepare('SELECT id, titulo, autor FROM livros WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch();

if (!$livro) {
    header('Location: livros.php?msg=' . urlencode('Livro não encontrado.'));
    exit;
}

// Processa exclusão após confirmação (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirmacao = obterEntrada('confirmar');

    if ($confirmacao === 'sim') {
        try {
            $stmt = $pdo->prepare('DELETE FROM livros WHERE id = :id');
            $stmt->execute([':id' => $id]);

            header('Location: livros.php?msg=' . urlencode('Livro excluído com sucesso!'));
            exit;
        } catch (PDOException $e) {
            header('Location: livros.php?msg=' . urlencode('Erro ao excluir livro.'));
            exit;
        }
    }

    header('Location: livros.php');
    exit;
}

$tituloPagina = 'Excluir Livro';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="pagina-titulo">Excluir Livro</h1>
<p class="pagina-subtitulo">Confirme a exclusão do registro</p>

<section class="secao">
    <div class="confirmacao-box">
        <p>
            Tem certeza que deseja excluir o livro<br>
            <strong>"<?= escapar($livro['titulo']) ?>"</strong><br>
            de <strong><?= escapar($livro['autor']) ?></strong>?
        </p>
        <p style="font-size: 0.9rem; color: var(--vermelho);">Esta ação não pode ser desfeita.</p>

        <form method="POST" action="excluir_livro.php?id=<?= (int) $id ?>" class="form-acoes" style="justify-content: center;">
            <input type="hidden" name="confirmar" value="sim">
            <button type="submit" class="btn btn-danger">Sim, Excluir</button>
            <a href="livros.php" class="btn btn-primary" style="background: var(--cinza-texto); border-color: var(--cinza-texto);">Cancelar</a>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
