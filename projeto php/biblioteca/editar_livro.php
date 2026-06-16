<?php
/**
 * editar_livro.php
 * Formulário para edição de livros existentes.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

exigirLogin();

$pdo = obterConexao();
$erro = '';

// Obtém e valida o ID do livro
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: livros.php?msg=' . urlencode('Livro não encontrado.'));
    exit;
}

// Busca o livro no banco
$stmt = $pdo->prepare('SELECT * FROM livros WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch();

if (!$livro) {
    header('Location: livros.php?msg=' . urlencode('Livro não encontrado.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo        = obterEntrada('titulo');
    $autor         = obterEntrada('autor');
    $categoria     = obterEntrada('categoria');
    $anoPublicacao = obterEntrada('ano_publicacao');
    $quantidade    = obterEntrada('quantidade');

    if (empty($titulo) || empty($autor) || empty($categoria) || empty($anoPublicacao) || $quantidade === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!is_numeric($anoPublicacao) || (int) $anoPublicacao < 1000 || (int) $anoPublicacao > (int) date('Y')) {
        $erro = 'Informe um ano de publicação válido.';
    } elseif (!is_numeric($quantidade) || (int) $quantidade < 0) {
        $erro = 'A quantidade deve ser um número igual ou maior que zero.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'UPDATE livros
                 SET titulo = :titulo,
                     autor = :autor,
                     categoria = :categoria,
                     ano_publicacao = :ano_publicacao,
                     quantidade = :quantidade
                 WHERE id = :id'
            );
            $stmt->execute([
                ':titulo'         => $titulo,
                ':autor'          => $autor,
                ':categoria'      => $categoria,
                ':ano_publicacao' => (int) $anoPublicacao,
                ':quantidade'     => (int) $quantidade,
                ':id'             => $id,
            ]);

            header('Location: livros.php?msg=' . urlencode('Livro atualizado com sucesso!'));
            exit;
        } catch (PDOException $e) {
            $erro = 'Erro ao atualizar livro. Tente novamente.';
        }
    }

    // Mantém dados do formulário em caso de erro
    $livro['titulo']         = $titulo;
    $livro['autor']          = $autor;
    $livro['categoria']      = $categoria;
    $livro['ano_publicacao'] = $anoPublicacao;
    $livro['quantidade']     = $quantidade;
}

$tituloPagina = 'Editar Livro';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="pagina-titulo">Editar Livro</h1>
<p class="pagina-subtitulo">Atualize as informações do livro #<?= escapar((string) $livro['id']) ?></p>

<?php if ($erro): ?>
    <div class="alerta alerta-erro"><?= escapar($erro) ?></div>
<?php endif; ?>

<section class="secao">
    <form method="POST" action="editar_livro.php?id=<?= (int) $id ?>" class="formulario">
        <div class="form-grupo">
            <label for="titulo" class="form-label">Título *</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                class="form-input"
                value="<?= escapar($livro['titulo']) ?>"
                required
            >
        </div>

        <div class="form-grupo">
            <label for="autor" class="form-label">Autor *</label>
            <input
                type="text"
                id="autor"
                name="autor"
                class="form-input"
                value="<?= escapar($livro['autor']) ?>"
                required
            >
        </div>

        <div class="form-grupo">
            <label for="categoria" class="form-label">Categoria *</label>
            <input
                type="text"
                id="categoria"
                name="categoria"
                class="form-input"
                value="<?= escapar($livro['categoria']) ?>"
                required
            >
        </div>

        <div class="form-grupo">
            <label for="ano_publicacao" class="form-label">Ano de Publicação *</label>
            <input
                type="number"
                id="ano_publicacao"
                name="ano_publicacao"
                class="form-input"
                min="1000"
                max="<?= date('Y') ?>"
                value="<?= escapar((string) $livro['ano_publicacao']) ?>"
                required
            >
        </div>

        <div class="form-grupo">
            <label for="quantidade" class="form-label">Quantidade Disponível *</label>
            <input
                type="number"
                id="quantidade"
                name="quantidade"
                class="form-input"
                min="0"
                value="<?= escapar((string) $livro['quantidade']) ?>"
                required
            >
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-success">Salvar Alterações</button>
            <a href="livros.php" class="btn btn-primary" style="background: var(--cinza-texto); border-color: var(--cinza-texto);">Cancelar</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
