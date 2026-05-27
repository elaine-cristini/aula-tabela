<?php
session_start();
require_once '../config/conexao.php';

// Segurança: Apenas requisições POST vindas de ADM logado
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['usuario_id']) || $_SESSION['usuario_perfil'] !== 'ADM') {
    header("Location: ../views/login.php");
    exit;
}

$masp   = trim($_POST['masp']);
$nome   = trim($_POST['nome']);
$perfil = $_POST['perfil'];
$cargo  = trim($_POST['cargo']);
$nivel  = trim($_POST['nivel']);
$grau   = trim($_POST['grau']);

// Define a senha padrão '123456' criptografada para o novo usuário
$senha_padrao = password_hash('123456', PASSWORD_DEFAULT);

if (!empty($masp) && !empty($nome) && !empty($perfil)) {
    try {
        // Verifica se o MASP já existe para evitar erro de duplicidade
        $sql_check = "SELECT id FROM usuarios WHERE masp = :masp";
        $stmt_check = $conexao->prepare($sql_check);
        $stmt_check->bindParam(':masp', $masp);
        $stmt_check->execute();
        
        if ($stmt_check->fetch()) {
            header("Location: ../views/usuarios.php?erro=masp_duplicado");
            exit;
        }

        // Insere o novo usuário no banco de dados
        $sql = "INSERT INTO usuarios (masp, nome, senha, perfil, cargo, nivel, grau, primeiro_acesso) 
                VALUES (:masp, :nome, :senha, :perfil, :cargo, :nivel, :grau, 1)";
        
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':masp', $masp);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':senha', $senha_padrao);
        $stmt->bindParam(':perfil', $perfil);
        $stmt->bindParam(':cargo', $cargo);
        $stmt->bindParam(':nivel', $nivel);
        $stmt->bindParam(':grau', $grau);
        
        $stmt->execute();

        header("Location: ../views/usuarios.php?sucesso=1");
        exit;

    } catch (PDOException $e) {
        die("Erro ao cadastrar funcionário: " . $e->getMessage());
    }
} else {
    header("Location: ../views/usuarios.php?erro=campos_vazios");
    exit;
}