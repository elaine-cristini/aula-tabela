<?php
session_start();
require_once '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['usuario_id'])) {
    header("Location: ../views/login.php");
    exit;
}

$usuario_id         = $_SESSION['usuario_id'];
$cargo_selecionado  = $_POST['cargo_selecionado']; 
$data               = $_POST['data'];
$hora_entrada       = $_POST['hora_entrada']; 
$hora_saida         = $_POST['hora_saida'];   
$materia            = trim($_POST['materia']);
$rubrica_turma      = trim($_POST['turmas']); // Ex: "101" ou "Apoio"

// Pega o array de aulas marcadas e junta em uma string separada por vírgula (Ex: "1,2,3")
$aulas_escolhidas   = isset($_POST['aulas']) ? implode(',', $_POST['aulas']) : '';
$quantidade_aulas   = isset($_POST['aulas']) ? count($_POST['aulas']) : 0;

if (!empty($data) && !empty($hora_entrada) && !empty($hora_saida) && !empty($aulas_escolhidas)) {
    try {
        // Mapeamento estratégico para a tabela atual do TCC:
        // 'turmas' armazena as aulas dadas ("1,2,3")
        // 'rubrica' armazena o texto identificador (Ex: "101")
        // 'observacoes' armazena a Matéria lecionada
        $sql = "INSERT INTO registro_ponto (usuario_id, data, hora_entrada, hora_saida, quantidade_aulas, turmas, rubrica, observacoes) 
                VALUES (:usuario_id, :data, :hora_entrada, :hora_saida, :quantidade_aulas, :turmas, :rubrica, :observacoes)";
        
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':data', $data);
        $stmt->bindParam(':hora_entrada', $hora_entrada);
        $stmt->bindParam(':hora_saida', $hora_saida);
        $stmt->bindParam(':quantidade_aulas', $quantidade_aulas);
        $stmt->bindParam(':turmas', $aulas_escolhidas);
        $stmt->bindParam(':rubrica', $rubrica_turma);
        $stmt->bindParam(':observacoes', $materia);
        
        $stmt->execute();
        
        header("Location: ../views/professor.php?sucesso=1");
        exit;

    } catch (PDOException $e) {
        die("Erro ao salvar o registro de ponto: " . $e->getMessage());
    }
} else {
    header("Location: ../views/professor.php?erro=selecione_aulas");
    exit;
}