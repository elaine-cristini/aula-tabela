<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ponto Diário do Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="text-primary fw-bold">Ponto Diário</h3>
                <p class="text-muted">Controle de Ponto do Professor</p>
            </div>

<?php if (isset($_GET['erro'])): ?>
    <div class="alert alert-danger text-center p-2" role="alert">
        <?php 
            if ($_GET['erro'] == 'dados_invalidos') echo "MASP ou Senha incorretos!";
            if ($_GET['erro'] == 'campos_vazios') echo "Preencha todos os campos!";
            if ($_GET['erro'] == 'perfil_invalido') echo "Perfil de usuário não identificado!";
        ?>
    </div>
<?php endif; ?> 
           
            <form action="../controllers/LoginController.php" method="POST">
                <div class="mb-3">
                    <label for="masp" class="form-label">MASP / Matrícula</label>
                    <input type="text" class="form-control" id="masp" name="masp" required placeholder="Digite seu MASP">
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" required placeholder="Digite sua senha">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Entrar no Sistema</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>