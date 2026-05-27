<?php
session_start();
require_once '../config/conexao.php';

// Segurança: Apenas ADM pode acessar a gestão de usuários
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_perfil'] !== 'ADM') {
    header("Location: login.php");
    exit;
}

// Busca todos os usuários cadastrados para listar na tabela
try {
    $sql = "SELECT id, masp, nome, perfil, cargo, nivel, grau FROM usuarios ORDER BY nome ASC";
    $stmt = $conexao->query($sql);
    $usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao listar usuários: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Ponto Diário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold"><i class="fa-solid fa-users-gear me-2"></i> Administração - Controle de Acesso</span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-chart-pie me-1"></i> Voltar Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm fw-bold"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row g-4">
        
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="fa-solid fa-user-plus me-2"></i> Cadastrar Novo Funcionário/Professor
                </div>
                <div class="card-body">
                    
                    <?php if (isset($_GET['sucesso'])): ?>
                        <div class="alert alert-success text-center p-2">Usuário cadastrado com sucesso!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['erro']) && $_GET['erro'] == 'masp_duplicado'): ?>
                        <div class="alert alert-danger text-center p-2">Este MASP já está cadastrado no sistema!</div>
                    <?php endif; ?>

                    <form action="../controllers/UsuarioController.php" method="POST">
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">MASP / Matrícula</label>
                                <input type="text" class="form-control" name="masp" required placeholder="Ex: 1548003">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Perfil de Acesso</label>
                                <select class="form-select" name="perfil" required>
                                    <option value="Professor" selected>Professor</option>
                                    <option value="Secretaria">Secretária</option>
                                    <option value="ADM">Administrador (ADM)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome Completo</label>
                            <input type="text" class="form-control" name="nome" required placeholder="Ex: Guldete Rosa de Jesus">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Turno / Designação (Exibido no Ponto)</label>
                            <input type="text" class="form-control" name="cargo" placeholder="Ex: Turno 11 ou Matutino">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-bold">Nível</label>
                                <input type="text" class="form-control" name="nivel" placeholder="Ex: I" value="I">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Grau</label>
                                <input type="text" class="form-control" name="grau" placeholder="Ex: A" value="A">
                            </div>
                        </div>

                        <div class="alert alert-info py-2 mb-3 small">
                            <i class="fa-solid fa-circle-info me-1"></i> A senha inicial padrão para o primeiro acesso será **123456**. O funcionário deverá alterá-la ao logar.
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa-solid fa-floppy-disk me-2"></i> Salvar Funcionário</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white fw-bold">
                    <i class="fa-solid fa-list me-2"></i> Funcionários Cadastrados no Sistema
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>MASP</th>
                                    <th>Nome</th>
                                    <th>Perfil</th>
                                    <th>Turno</th>
                                    <th>Nível/Grau</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $user): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($user['masp']); ?></td>
                                        <td><?php echo htmlspecialchars($user['nome']); ?></td>
                                        <td>
                                            <span class="badge <?php 
                                                echo $user['perfil'] === 'ADM' ? 'bg-danger' : ($user['perfil'] === 'Secretaria' ? 'bg-warning text-dark' : 'bg-success'); 
                                            ?>">
                                                <?php echo $user['perfil']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['cargo'] ?? '-'); ?></td>
                                        <td><span class="badge bg-light text-dark"><?php echo htmlspecialchars($user['nivel'] . ' - ' . $user['grau']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>