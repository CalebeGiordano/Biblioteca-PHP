<?php
/**
 * conexao.php
 * Estabelece a conexão com o banco de dados MySQL utilizando PDO.
 * Centraliza as configurações para facilitar manutenção.
 */

// Configurações do banco de dados — ajuste conforme seu ambiente
define('DB_HOST', 'localhost');
define('DB_NAME', 'biblioteca');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Retorna uma instância PDO conectada ao banco de dados.
 *
 * @return PDO
 */
function obterConexao(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $opcoes = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        } catch (PDOException $e) {
            // Em ambiente acadêmico, exibe mensagem amigável
            die('Erro ao conectar ao banco de dados. Verifique as configurações em includes/conexao.php');
        }
    }

    return $pdo;
}
