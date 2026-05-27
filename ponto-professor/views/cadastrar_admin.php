<?php
require_once '../config/conexao.php';

try {
    // 1. Desativa a checagem de chaves estrangeiras temporariamente
    $conexao->exec("SET FOREIGN_KEY_CHECKS = 0");

    // 2. Limpa os dados antigos da tabela de usuários para evitar duplicados
    $conexao->exec("TRUNCATE TABLE usuarios");

    // 3. Cria a senha criptografada correta usando a função nativa do PHP
    $senha_cripto = password_hash('123456', PASSWORD_DEFAULT);

    // 4. Prepara a inserção do Administrador Padrão
    $sql = "INSERT INTO usuarios (masp, nome, senha, perfil, primeiro_acesso) 
            VALUES ('admin', 'Administrador do Sistema', :senha, 'ADM', 1)";
    
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(':senha', $senha_cripto);
    $stmt->execute();

    // Inserir um Professor de Teste (Senha padrão: 123456)
    $senha_prof = password_hash('123456', PASSWORD_DEFAULT);
    $sql_prof = "INSERT INTO usuarios (masp, nome, senha, perfil, primeiro_acesso) 
                 VALUES ('111222', 'Geovanio Mendes', :senha, 'Professor', 0)";
    $stmt_prof = $conexao->prepare($sql_prof);
    $stmt_prof->bindParam(':senha', $senha_prof);
    $stmt_prof->execute();
    
    // 5. Reativa as chaves estrangeiras
    $conexao->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "<h2 style='color: green; text-align: center; margin-top: 50px;'>
            ✅ Usuário 'admin' com a senha '123456' foi gravado com sucesso!
          </h2>";
    echo "<p style='text-align: center;'>
            <a href='login.php' style='font-size: 18px; color: blue;'>Clique aqui para voltar e testar o Login</a>
          </p>";

} catch (PDOException $e) {
    echo "<h2 style='color: red; text-align: center; margin-top: 50px;'>
            ❌ Erro ao registrar o usuário: " . $e->getMessage() . "
          </h2>";
}
?>

