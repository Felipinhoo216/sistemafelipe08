<?php
include 'conecta.php';

if (!isset($_SESSION['email_usuario'])) {
    header('Location: index.php');
    exit;
}

$email_usuario = $_SESSION['email_usuario'];

$sql = "DELETE FROM usuarios WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':email', $email_usuario);

if ($stmt->execute()) {
    session_destroy();
    header('Location: index.php');
    exit;
} else {
    echo "Erro ao excluir conta.";
}
?>