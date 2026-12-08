<?php
include 'conecta.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['email_usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success">
            <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['email_usuario']); ?>!</h2>
            <p>Estás autenticado com sucesso no sistema.</p>
        </div>
        <hr>
        <div class="d-flex gap-2">
            <a href="senha.php" class="btn btn-warning">Alterar Senha</a>
            <a href="logout.php" class="btn btn-danger">Terminar Sessão (Logout)</a>
            <a href="excluir_conta.php" class="btn btn-outline-danger" onclick="return confirm('Tens a certeza que queres excluir a tua conta?')">Excluir Conta</a>
        </div>
    </div>
</body>
</html>