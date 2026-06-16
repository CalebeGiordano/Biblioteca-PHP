<?php
/**
 * login.php
 * Página de autenticação de usuários.
 */

require_once __DIR__ . '/includes/autenticacao.php';
require_once __DIR__ . '/includes/conexao.php';

redirecionarSeLogado();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = obterEntrada('email');
    $senha = obterEntrada('senha');

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } else {
        try {
            $pdo = obterConexao();
            $stmt = $pdo->prepare('SELECT id, nome, email, senha FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                // Regenera ID da sessão para evitar fixação de sessão
                session_regenerate_id(true);

                $_SESSION['usuario_id']    = $usuario['id'];
                $_SESSION['usuario_nome']  = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];

                header('Location: dashboard.php');
                exit;
            }

            $erro = 'E-mail ou senha incorretos.';
        } catch (PDOException $e) {
            $erro = 'Erro ao processar login. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistema de Biblioteca</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-auth">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="auth-logo-icone">📚</span>
            <h1>Biblioteca Acadêmica</h1>
            <p>Faça login para acessar o sistema</p>
        </div>

        <?php if ($erro): ?>
            <div class="alerta alerta-erro"><?= escapar($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="formulario">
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
                    autofocus
                >
            </div>

            <div class="form-grupo">
                <label for="senha" class="form-label">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    class="form-input"
                    placeholder="Digite sua senha"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
        </form>

        <p class="auth-link">
            Não tem conta? <a href="cadastro_usuario.php">Cadastre-se aqui</a>
        </p>
    </div>
</body>
</html>
