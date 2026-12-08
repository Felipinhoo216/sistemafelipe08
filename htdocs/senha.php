<?php
include 'conecta.php';

if (!isset($_SESSION['email_usuario'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_SESSION['email_usuario'];
    $nova_senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios SET senha = :senha WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':senha', $nova_senha);
    $stmt->bindParam(':email', $email_usuario);

    if ($stmt->execute()) {
        $sucesso = "Senha alterada com sucesso!";
    } else {
        $erro = "Erro ao alterar a senha.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Alterar Senha</h2>
        <?php 
        if (!empty($sucesso)) { echo "<div class='alert alert-success'>$sucesso</div>"; }
        if (!empty($erro)) { echo "<div class='alert alert-danger'>$erro</div>"; }
        ?>
        <form method="POST">
            <div class="mb-3">
                <label>Nova Senha:</label>
                <input type="password" name="nova_senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning">Atualizar Senha</button>
            <a href="inicio.php" class="btn btn-secondary">Voltar</a>
        </form>
    </div>
</body>
</html>