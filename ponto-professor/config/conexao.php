<?php
$host = 'localhost';
$db_name = 'ponto_professor';
$username = 'root';
$password = ''; // Padrão do XAMPP é vazio

try {
    $conexao = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>