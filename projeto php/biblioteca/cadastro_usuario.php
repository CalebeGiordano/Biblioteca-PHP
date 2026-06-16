<?php
/**
 * cadastro_usuario.php
 * Página de registro de novos usuários no sistema.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

redirecionarSeLogado();

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = obterEntrada('nome');
    $email           = obterEntrada('email');
    $senha           = obterEntrada('senha');
    $confirmarSenha  = obterEntrada('confirmar_senha');

    // Validações dos campos
    if (empty($nome) || empty($email) || empty($senha) || empty($confirmarSenha)) {
        $erro = 'Preencha todos os campos.';
    } elseif (strlen($nome) < 3) {
        $erro = 'O nome deve ter pelo menos 3 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmarSenha) {
        $erro = 'As senhas não coincidem.';
    } else {
        try {
            $pdo = obterConexao();

            // Verifica se o e-mail já está cadastrado
            $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);

            if ($stmt->fetch()) {
                $erro = 'Este e-mail já está cadastrado.';
            } else {
                // Criptografa a senha com password_hash
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    'INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)'
                );
                $stmt->execute([
                    ':nome'  => $nome,
                    ':email' => $email,
                    ':senha' => $senhaHash,
                ]);

                $sucesso = 'Cadastro realizado com sucesso! Você já pode fazer login.';
            }
        } catch (PDOException $e) {
            $erro = 'Erro ao cadastrar usuário. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Sistema de Biblioteca</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-auth">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="auth-logo-icone">📚</span>
            <h1>Criar Conta</h1>
            <p>Preencha os dados para se cadastrar</p>
        </div>

        <?php if ($erro): ?>
            <div class="alerta alerta-erro"><?= escapar($erro) ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="alerta alerta-sucesso"><?= escapar($sucesso) ?></div>
        <?php endif; ?>

        <form method="POST" action="cadastro_usuario.php" class="formulario">
            <div class="form-grupo">
                <label for="nome" class="form-label">Nome completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    class="form-input"
                    placeholder="Seu nome"
                    value="<?= escapar(obterEntrada('nome')) ?>"
                    required
                    autofocus
                >
            </div>

            <div class="form-grupo">
                <label for="email" class="form-label">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input"
                    placeholder="seu@email.com"
                    value="<?= escapar(obterEntrada('email')) ?>"
                    required
                >
            </div>

            <div class="form-grupo">
                <label for="senha" class="form-label">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    class="form-input"
                    placeholder="Mínimo 6 caracteres"
                    required
                >
            </div>

            <div class="form-grupo">
                <label for="confirmar_senha" class="form-label">Confirmar senha</label>
                <input
                    type="password"
                    id="confirmar_senha"
                    name="confirmar_senha"
                    class="form-input"
                    placeholder="Repita a senha"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
        </form>

        <p class="auth-link">
            Já tem conta? <a href="login.php">Faça login</a>
        </p>
    </div>
</body>
</html>
