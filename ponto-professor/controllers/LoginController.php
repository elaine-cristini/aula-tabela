<?php
// Inicia a sessão para salvar os dados do usuário logado [cite: 93]
session_start();

// Importa o arquivo de conexão com o banco de dados
require_once '../config/conexao.php';

// Verifica se o formulário foi enviado via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Pega os dados do formulário e remove espaços extras
    $masp = trim($_POST['masp']);
    $senha = trim($_POST['senha']);

    if (!empty($masp) && !empty($senha)) {
        try {
            // Busca o usuário no banco de dados pelo MASP (Matrícula)
            $sql = "SELECT * FROM usuarios WHERE masp = :masp";
            $stmt = $conexao->prepare($sql);
            $stmt->bindParam(':masp', $masp);
            $stmt->execute();
            
            $usuario = $stmt->fetch();

            // Se o usuário existir, vamos verificar a senha
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                
                // Salva os dados mais importantes na sessão do PHP [cite: 93]
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_masp'] = $usuario['masp'];
                $_SESSION['usuario_perfil'] = $usuario['perfil'];

                // Regra de Negócio: Se for o primeiro acesso, obriga a mudar a senha 
                if ($usuario['primeiro_acesso'] == 1) {
                    header("Location: ../views/mudar_senha.php");
                    exit;
                }

                // Redirecionamento baseado no perfil de acesso (Compatível com PHP 8.0) [cite: 96]
                if ($_SESSION['usuario_perfil'] === 'ADM' || $_SESSION['usuario_perfil'] === 'Secretaria') {
                    // ADM e Secretária vão para a Dashboard principal [cite: 98-101, 104]
                    header("Location: ../views/dashboard.php");
                    exit;
                } else if ($_SESSION['usuario_perfil'] === 'Professor') {
                    // Professor vai direto para a tela de lançamento do seu ponto [cite: 102, 127]
                    header("Location: ../views/professor.php");
                    exit;
                } else {
                    header("Location: ../views/login.php?erro=perfil_invalido");
                    exit;
                }

            } else {
                // Senha incorreta ou usuário não encontrado
                header("Location: ../views/login.php?erro=dados_invalidos");
                exit;
            }

        } catch (PDOException $e) {
            die("Erro no sistema: " . $e->getMessage());
        }
    } else {
        header("Location: ../views/login.php?erro=campos_vazios");
        exit;
    }
} else {
    header("Location: ../views/login.php");
    exit;
}