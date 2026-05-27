<?php
session_start();
require_once '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $usuario_id = $_SESSION['usuario_id'];

    if ($nova_senha !== $confirmar_senha) {
        header("Location: ../views/mudar_senha.php?erro=senhas_diferentes");
        exit;
    }

    if (strlen($nova_senha) < 6) {
        header("Location: ../views/mudar_senha.php?erro=senha_curta");
        exit;
    }

    try {
        // Criptografa a nova senha informada
        $senha_cripto = password_hash($nova_senha, PASSWORD_DEFAULT);

        // Atualiza a senha e desmarca o sinalizador de primeiro acesso 
        $sql = "UPDATE usuarios SET senha = :senha, primeiro_acesso = 0 WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':senha', $senha_cripto);
        $stmt->bindParam(':id', $usuario_id);
        $stmt->execute();

        // Redireciona o usuário para a página correspondente ao perfil dele [cite: 96]
        if ($_SESSION['usuario_perfil'] === 'Professor') {
            header("Location: ../views/professor.php");
        } else {
            header("Location: ../views/dashboard.php");
        }
        exit;

    } catch (PDOException $e) {
        die("Erro ao atualizar senha: " . $e->getMessage());
    }
} else {
    header("Location: ../views/login.php");
    exit;
}