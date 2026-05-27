<?php
session_start();
// Segurança: Impede que qualquer pessoa acesse essa página sem estar logada [cite: 96]
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primeiro Acesso - Mudar Senha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card-custom { max-width: 450px; margin-top: 80px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card shadow-sm card-custom w-100">
        <div class="card-body p-4">
            <h3 class="text-center text-warning fw-bold mb-3">Primeiro Acesso</h3>
            [cite_start]<p class="text-muted text-center mb-4">Por motivos de segurança, você deve alterar a sua senha inicial antes de continuar[cite: 95].</p>

            <?php if (isset($_GET['erro'])): ?>
                <div class="alert alert-danger text-center p-2">
                    <?php 
                        if ($_GET['erro'] == 'senhas_diferentes') echo "As senhas não coincidem!";
                        if ($_GET['erro'] == 'senha_curta') echo "A nova senha deve ter no mínimo 6 caracteres!";
                    ?>
                </div>
            <?php endif; ?>

            <form action="../controllers/MudarSenhaController.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nova Senha</label>
                    <input type="password" class="form-control" name="nova_senha" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirme a Nova Senha</label>
                    <input type="password" class="form-control" name="confirmar_senha" required minlength="6">
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-bold py-2">Atualizar Senha</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>