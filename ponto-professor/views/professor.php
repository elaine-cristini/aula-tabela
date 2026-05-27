<?php
session_start();
require_once '../config/conexao.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_perfil'] !== 'Professor') {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// 1. Busca os dados do professor para o cabeçalho
try {
    $sql_user = "SELECT * FROM usuarios WHERE id = :id";
    $stmt_user = $conexao->prepare($sql_user);
    $stmt_user->bindParam(':id', $usuario_id);
    $stmt_user->execute();
    $prof = $stmt_user->fetch();
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}

// 2. Busca os pontos lançados
try {
    $sql_pontos = "SELECT * FROM registro_ponto WHERE usuario_id = :usuario_id ORDER BY data ASC";
    $stmt_pontos = $conexao->prepare($sql_pontos);
    $stmt_pontos->bindParam(':usuario_id', $usuario_id);
    $stmt_pontos->execute();
    $pontos = $stmt_pontos->fetchAll();
    
    // Contadores do rodapé físico
    $total_presencas = count($pontos);
    $total_faltas = 0;
    $total_licencas = 0;
    $total_ferias = 0;
    $frequencia_total = $total_presencas; 
} catch (PDOException $e) {
    die("Erro ao buscar pontos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ponto Diário do Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .livro-ponto { background-color: #fff; border: 2px solid #333; padding: 25px; border-radius: 4px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        .cabecalho-livro label { font-weight: bold; text-transform: uppercase; font-size: 11px; color: #555; }
        .cabecalho-livro .dado { border-bottom: 1px dotted #000; padding-bottom: 2px; font-weight: 600; color: #111; min-height: 23px; }
        
        /* Estilização da Tabela igual ao Livro Físico */
        .table-ponto { border: 1px solid #000 !important; }
        .table-ponto th { font-size: 10px; text-transform: uppercase; text-align: center; vertical-align: middle; background-color: #f8f9fa !important; border: 1px solid #000 !important; font-weight: bold; }
        .table-ponto td { border: 1px solid #000 !important; text-align: center; font-size: 13px; padding: 6px 2px; }
        .col-aula { width: 55px; background-color: #fcfcfc; font-weight: bold; color: #212529; }
        .resumo-mensal-box { border: 1px solid #000; padding: 10px; background-color: #fafafa; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold"><i class="fa-solid fa-book-open me-2"></i> SISTEMA DE PONTO ELETRÔNICO</span>
        <a href="logout.php" class="btn btn-danger btn-sm fw-bold"><i class="fa-solid fa-right-from-bracket"></i> SAIR</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row g-4">
        
        <div class="col-xl-3 col-lg-4">
            <div class="card shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white fw-bold text-center">
                    LANÇAR DIÁRIO DE PONTO
                </div>
                <div class="card-body">
                    <form action="../controllers/PontoController.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Vínculo / Cargo</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="cargo_selecionado" id="cargo1" value="Cargo 1" checked>
                                <label class="btn btn-outline-primary w-100 fw-bold" for="cargo1">Cargo 1</label>
                                <input type="radio" class="btn-check" name="cargo_selecionado" id="cargo2" value="Cargo 2">
                                <label class="btn btn-outline-primary w-100 fw-bold" for="cargo2">Cargo 2</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Data</label>
                            <input type="date" class="form-control" name="data" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold">Hora Entrada</label>
                                <input type="time" class="form-control" name="hora_entrada" value="07:00" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Hora Saída</label>
                                <input type="time" class="form-control" name="hora_saida" value="11:25" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Matéria Lecionada</label>
                            <input type="text" class="form-control" name="materia" placeholder="Ex: Matemática" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Selecione as Aulas Ministradas:</label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <input type="checkbox" class="btn-check" id="aula1" name="aulas[]" value="1">
                                    <label class="btn btn-outline-secondary btn-sm w-100" for="aula1">1ª Aula</label>
                                </div>
                                <div class="col-4">
                                    <input type="checkbox" class="btn-check" id="aula2" name="aulas[]" value="2">
                                    <label class="btn btn-outline-secondary btn-sm w-100" for="aula2">2ª Aula</label>
                                </div>
                                <div class="col-4">
                                    <input type="checkbox" class="btn-check" id="aula3" name="aulas[]" value="3">
                                    <label class="btn btn-outline-secondary btn-sm w-100" for="aula3">3ª Aula</label>
                                </div>
                                <div class="col-4">
                                    <input type="checkbox" class="btn-check" id="aula4" name="aulas[]" value="4">
                                    <label class="btn btn-outline-secondary btn-sm w-100" for="aula4">4ª Aula</label>
                                </div>
                                <div class="col-4">
                                    <input type="checkbox" class="btn-check" id="aula5" name="aulas[]" value="5">
                                    <label class="btn btn-outline-secondary btn-sm w-100" for="aula5">5ª Aula</label>
                                </div>
                                <div class="col-4">
                                    <input type="checkbox" class="btn-check" id="aula6" name="aulas[]" value="6">
                                    <label class="btn btn-outline-secondary btn-sm w-100" for="aula6">6ª Aula</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Turma Atendida (Rubrica)</label>
                            <input type="text" class="form-control" name="turmas" placeholder="Ex: 101 ou Apoio" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold py-2"><i class="fa-solid fa-floppy-disk me-2"></i> Assinar Livro Ponto</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-8">
            <div class="livro-ponto">
                <div class="text-center mb-4">
                    <h4 class="fw-bold m-0" style="letter-spacing: 2px;">PONTO DIÁRIO DO PROFESSOR</h4>
                </div>

                <div class="row g-3 cabecalho-livro mb-4">
                    <div class="col-md-2">
                        <label>Mês</label>
                        <div class="dado">Maio</div>
                    </div>
                    <div class="col-md-2">
                        <label>Ano</label>
                        <div class="dado">2026</div>
                    </div>
                    <div class="col-md-2">
                        <label>Turno</label>
                        <div class="dado"><?php echo htmlspecialchars($prof['cargo'] ?? '11'); ?></div>
                    </div>
                    <div class="col-md-6">
                        <label>MASP</label>
                        <div class="dado"><?php echo htmlspecialchars($prof['masp']); ?></div>
                    </div>

                    <div class="col-md-6">
                        <label>Nome do Professor(a)</label>
                        <div class="dado"><?php echo htmlspecialchars($prof['nome']); ?></div>
                    </div>
                    <div class="col-md-6">
                        <label>Matérias que leciona</label>
                        <div class="dado">Ver discriminado nas colunas abaixo</div>
                    </div>

                    <div class="col-md-3">
                        <label>Cargo</label>
                        <div class="dado">PEBDIA</div>
                    </div>
                    <div class="col-md-3">
                        <label>Nível</label>
                        <div class="dado"><?php echo htmlspecialchars($prof['nivel'] ?? 'I'); ?></div>
                    </div>
                    <div class="col-md-3">
                        <label>Grau</label>
                        <div class="dado"><?php echo htmlspecialchars($prof['grau'] ?? 'A'); ?></div>
                    </div>
                    <div class="col-md-3">
                        <label>Situação</label>
                        <div class="dado">Ativo</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-ponto align-middle">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 50px;">Dias</th>
                                <th rowspan="2" style="width: 80px;">Hora de Entrada</th>
                                <th rowspan="2">Assinaturas</th>
                                <th colspan="6">Turmas / Rubrica</th>
                                <th rowspan="2" style="width: 80px;">Hora de Saída</th>
                            </tr>
                            <tr>
                                <th class="col-aula">1ª Aula</th>
                                <th class="col-aula">2ª Aula</th>
                                <th class="col-aula">3ª Aula</th>
                                <th class="col-aula">4ª Aula</th>
                                <th class="col-aula">5ª Aula</th>
                                <th class="col-aula">6ª Aula</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pontos) > 0): ?>
                                <?php foreach ($pontos as $ponto): ?>
                                    <?php 
                                        // Decodifica a informação de quais aulas foram marcadas (Ex: "1,2,3")
                                        $aulas_feitas = explode(',', $ponto['turmas']); 
                                        $rubrica_texto = htmlspecialchars($ponto['rubrica']); // O texto da turma/rubrica (ex: 101 ou Apoio)
                                    ?>
                                    <tr>
                                        <td class="fw-bold bg-light"><?php echo date('d', strtotime($ponto['data'])); ?></td>
                                        <td class="text-primary fw-bold"><?php echo substr($ponto['hora_entrada'], 0, 5); ?></td>
                                        <td class="text-start ps-2 font-monospace" style="font-size: 11px;">
                                            <strong><?php echo htmlspecialchars($prof['nome']); ?></strong> 
                                            <br><small class="text-muted">(<?php echo htmlspecialchars($ponto['observacoes']); ?>)</small>
                                        </td>
                                        
                                        <td><?php echo in_array('1', $aulas_feitas) ? $rubrica_texto : '-'; ?></td>
                                        <td><?php echo in_array('2', $aulas_feitas) ? $rubrica_texto : '-'; ?></td>
                                        <td><?php echo in_array('3', $aulas_feitas) ? $rubrica_texto : '-'; ?></td>
                                        <td><?php echo in_array('4', $aulas_feitas) ? $rubrica_texto : '-'; ?></td>
                                        <td><?php echo in_array('5', $aulas_feitas) ? $rubrica_texto : '-'; ?></td>
                                        <td><?php echo in_array('6', $aulas_feitas) ? $rubrica_texto : '-'; ?></td>
                                        
                                        <td class="text-danger fw-bold"><?php echo substr($ponto['hora_saida'], 0, 5); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">Nenhum registro lançado para este mês.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="resumo-mensal-box mt-4">
                    <div class="text-center mb-2"><strong style="font-size: 11px; letter-spacing: 1px;">RESUMO MENSAL</strong></div>
                    <div class="row text-center g-2 font-monospace" style="font-size: 13px;">
                        <div class="col border-end">Presenças: <strong><?php echo $total_presencas; ?></strong></div>
                        <div class="col border-end">Faltas: <strong><?php echo $total_faltas; ?></strong></div>
                        <div class="col border-end">Licenças: <strong><?php echo $total_licencas; ?></strong></div>
                        <div class="col border-end">Férias: <strong><?php echo $total_ferias; ?></strong></div>
                        <div class="col">Frequência Total: <strong class="text-success"><?php echo $frequencia_total; ?></strong></div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>