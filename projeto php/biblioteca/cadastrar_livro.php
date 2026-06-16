<?php
/**
 * cadastrar_livro.php
 * Formulário para cadastro de novos livros no acervo.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

exigirLogin();

$erro = '';
$pdo = obterConexao();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo        = obterEntrada('titulo');
    $autor         = obterEntrada('autor');
    $categoria     = obterEntrada('categoria');
    $anoPublicacao = obterEntrada('ano_publicacao');
    $quantidade    = obterEntrada('quantidade');

    // Validação dos campos obrigatórios
    if (empty($titulo) || empty($autor) || empty($categoria) || empty($anoPublicacao) || $quantidade === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!is_numeric($anoPublicacao) || (int) $anoPublicacao < 1000 || (int) $anoPublicacao > (int) date('Y')) {
        $erro = 'Informe um ano de publicação válido.';
    } elseif (!is_numeric($quantidade) || (int) $quantidade < 0) {
        $erro = 'A quantidade deve ser um número igual ou maior que zero.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO livros (titulo, autor, categoria, ano_publicacao, quantidade)
                 VALUES (:titulo, :autor, :categoria, :ano_publicacao, :quantidade)'
            );
            $stmt->execute([
                ':titulo'         => $titulo,
                ':autor'          => $autor,
                ':categoria'      => $categoria,
                ':ano_publicacao' => (int) $anoPublicacao,
                ':quantidade'     => (int) $quantidade,
            ]);

            header('Location: livros.php?msg=' . urlencode('Livro cadastrado com sucesso!'));
            exit;
        } catch (PDOException $e) {
            $erro = 'Erro ao cadastrar livro. Tente novamente.';
        }
    }
}

$tituloPagina = 'Cadastrar Livro';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="pagina-titulo">Cadastrar Livro</h1>
<p class="pagina-subtitulo">Adicione um novo livro ao acervo da biblioteca</p>

<?php if ($erro): ?>
    <div class="alerta alerta-erro"><?= escapar($erro) ?></div>
<?php endif; ?>

<section class="secao">
    <form method="POST" action="cadastrar_livro.php" class="formulario">
        <div class="form-grupo">
            <label for="titulo" class="form-label">Título *</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                class="form-input"
                placeholder="Ex: Dom Casmurro"
                value="<?= escapar(obterEntrada('titulo')) ?>"
                required
                autofocus
            >
        </div>

        <div class="form-grupo">
            <label for="autor" class="form-label">Autor *</label>
            <input
                type="text"
                id="autor"
                name="autor"
                class="form-input"
                placeholder="Ex: Machado de Assis"
                value="<?= escapar(obterEntrada('autor')) ?>"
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
                placeholder="Ex: Literatura Brasileira"
                value="<?= escapar(obterEntrada('categoria')) ?>"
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
                placeholder="Ex: 1899"
                min="1000"
                max="<?= date('Y') ?>"
                value="<?= escapar(obterEntrada('ano_publicacao')) ?>"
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
                placeholder="Ex: 5"
                min="0"
                value="<?= escapar(obterEntrada('quantidade') ?: '1') ?>"
                required
            >
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-success">Salvar Livro</button>
            <a href="livros.php" class="btn btn-primary" style="background: var(--cinza-texto); border-color: var(--cinza-texto);">Cancelar</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
