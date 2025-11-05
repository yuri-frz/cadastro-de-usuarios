<?php
// src/index.php

$host = 'db';          // O nome do serviço do MySQL no docker-compose.yml
$db   = 'db_usuarios';  // O nome do banco de dados
$user = 'user_app';     // O usuário definido no docker-compose.yml
$pass = 'user_password';// A senha definida no docker-compose.yml
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$mensagem = '';
$usuarios_cadastrados = [];

try {
    // 1. CONEXÃO COM O BANCO DE DADOS
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 2. LÓGICA DE INSERÇÃO
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);

        if (!empty($nome) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
            $stmt->execute([$nome, $email]);
            $mensagem = '<p style="color: green;">Usuário **' . htmlspecialchars($nome) . '** cadastrado com sucesso!</p>';
        } else {
            $mensagem = '<p style="color: red;">Por favor, preencha o nome e um e-mail válido.</p>';
        }
    }

    // 3. RECUPERAÇÃO DOS DADOS (PARA EXIBIÇÃO)
    $stmt = $pdo->query("SELECT nome, email, data_registro FROM usuarios ORDER BY id DESC");
    $usuarios_cadastrados = $stmt->fetchAll();

} catch (\PDOException $e) {
    // Trata erros de conexão ou SQL
    $mensagem = '<p style="color: red;">Erro de Conexão com o Banco de Dados: ' . $e->getMessage() . '</p>';
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuários com Docker Compose</title>
</head>
<body>
    <h1>Cadastro de Usuários (PHP + MySQL + Docker Compose)</h1>

    <?= $mensagem ?>

    <form method="POST">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <hr>

    <h2>Usuários Cadastrados:</h2>
    <?php if ($usuarios_cadastrados): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Data de Cadastro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios_cadastrados as $usuario): ?>
                    <tr>
                        <td><?= htmlspecialchars($usuario['nome']) ?></td>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                        <td><?= $usuario['data_registro'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum usuário cadastrado ainda.</p>
    <?php endif; ?>
</body>
</html>