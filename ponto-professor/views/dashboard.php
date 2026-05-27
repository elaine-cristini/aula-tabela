<?php
session_start();
// Proteção da página: impede acesso de quem não está logado ou não é ADM/Secretaria [cite: 93, 96]
if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_perfil'] !== 'ADM' && $_SESSION['usuario_perfil'] !== 'Secretaria')) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ponto Diário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-3 text-white">
            <h4 class="text-center text-primary fw-bold mb-4">Ponto Diário</h4>
            <p class="text-muted small text-center">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?> (<?php echo $_SESSION['usuario_perfil']; ?>)</p>
            <hr>
            <ul class="nav flex-column gap-2">
                <li class="nav-item"><a href="dashboard.php" class="nav-link text-white active"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a></li>
                <?php if ($_SESSION['usuario_perfil'] === 'ADM'): ?>
                    <li class="nav-item"><a href="usuarios.php" class="nav-link text-white"><i class="fa-solid fa-users me-2"></i> Gerenciar Usuários</a></li>
                <?php endif; ?>
                <li class="nav-item"><a href="secretaria.php" class="nav-link text-white"><i class="fa-solid fa-calendar-check me-2"></i> Ocorrências</a></li>
                <li class="nav-item"><a href="relatorios.php" class="nav-link text-white"><i class="fa-solid fa-file-invoice me-2"></i> Relatórios</a></li>
                <hr>
                <li class="nav-item"><a href="logout.php" class="nav-link text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Sair</a></li>
            </ul>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Painel de Controle Administrativo</h2>
                <span class="badge bg-secondary p-2"><?php echo date('d/m/Y'); ?></span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4 col-xl-2">
                    <div class="card bg-primary text-white h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h6>Professores</h6>
                            <h3>5</h3> </div>
                    </div>
                </div>
                <div class="col-md-4 col-xl-2">
                    <div class="card bg-success text-white h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h6>Presenças (Mês)</h6>
                            <h3>120</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xl-2">
                    <div class="card bg-danger text-white h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h6>Faltas</h6>
                            <h3>2</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xl-2">
                    <div class="card bg-warning text-dark h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h6>Licenças</h6>
                            <h3>1</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xl-2">
                    <div class="card bg-info text-white h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h6>Em Férias</h6>
                            <h3>0</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-4 shadow-sm">
                <h5>Acesso Rápido Funcional</h5>
                [cite_start]<p class="text-muted">Utilize o menu lateral esquerdo para navegar pelas ferramentas de monitoramento de ponto e emissão de relatórios escolares[cite: 112].</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>