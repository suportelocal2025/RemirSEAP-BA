<?php $pageTitle = 'Detalhes do Apenado'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-person-badge"></i> <?= htmlspecialchars($apenado['nome']) ?></h2>
        <p class="text-muted mb-0">Matrícula: <?= htmlspecialchars($apenado['matricula']) ?></p>
    </div>
    <a href="/gestor/apenados" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center bg-light">
            <div class="card-body">
                <h5 class="text-muted">Unidade</h5>
                <h4><?= htmlspecialchars($apenado['unidade_nome'] ?? 'N/A') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-info text-white">
            <div class="card-body">
                <h5>Dias Trabalhados</h5>
                <h2><?= array_sum(array_column($totalPorTipo, 'dias_trabalhados')) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-success text-white">
            <div class="card-body">
                <h5>Dias Remidos</h5>
                <h2><?= $totalRemido ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-primary text-white">
            <div class="card-body">
                <h5>Data Entrada</h5>
                <h4><?= $apenado['data_entrada'] ? date('d/m/Y', strtotime($apenado['data_entrada'])) : 'N/A' ?></h4>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($totalPorTipo)): ?>
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Resumo por Tipo de Remissão</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr><th>Tipo</th><th>Dias Trabalhados</th><th>Dias Remidos</th></tr>
            </thead>
            <tbody>
                <?php foreach ($totalPorTipo as $tipo): ?>
                <tr>
                    <td><?= htmlspecialchars($tipo['nome']) ?></td>
                    <td><?= $tipo['dias_trabalhados'] ?></td>
                    <td><span class="badge bg-success"><?= $tipo['dias_remidos'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Remissões</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#novaRemissaoModal">
            <i class="bi bi-plus-lg"></i> Nova Remissão
        </button>
    </div>
    <div class="card-body">
        <?php if (empty($remissoes)): ?>
        <p class="text-muted text-center">Nenhuma remissão cadastrada</p>
        <?php else: ?>
        <div class="accordion" id="remissoesAccordion">
            <?php foreach ($remissoes as $i => $remissao): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" 
                            data-bs-toggle="collapse" data-bs-target="#remissao<?= $remissao['id'] ?>">
                        <span class="me-3">
                            <span class="badge bg-primary"><?= htmlspecialchars($remissao['tipo_nome']) ?></span>
                        </span>
                        <?php if ($remissao['data_inicio']): ?>
                        <span class="text-muted me-3">
                            Início: <?= date('d/m/Y', strtotime($remissao['data_inicio'])) ?>
                        </span>
                        <?php 
                        $isEstudo = ($remissao['tipo_calculo'] ?? 'trabalho') === 'estudo';
                        $unidade = $isEstudo ? 'horas' : 'dias';
                        $divisor = $remissao['dias_por_remissao'] ?? 3;
                        $diasRemidos = floor($remissao['dias_trabalhados'] / $divisor);
                        ?>
                        <span class="badge bg-info"><?= $remissao['dias_trabalhados'] ?> <?= $unidade ?></span>
                        <span class="badge bg-success ms-2"><?= $diasRemidos ?> remidos</span>
                        <?php else: ?>
                        <span class="badge bg-warning text-dark me-3">Aguardando aprovação do Diretor</span>
                        <?php endif; ?>
                        <?php 
                        $status = $remissao['status_formularios'];
                        $preenchidos = $status['preenchidos'] ?? 0;
                        $total = $status['total'] ?? 0;
                        ?>
                        <span class="badge bg-<?= $preenchidos == $total ? 'success' : 'warning' ?> ms-2">
                            <?= $preenchidos ?>/<?= $total ?> formulários
                        </span>
                    </button>
                </h2>
                <div id="remissao<?= $remissao['id'] ?>" class="accordion-collapse collapse <?= $i == 0 ? 'show' : '' ?>">
                    <div class="accordion-body">
                        <?php if ($remissao['data_inicio']): ?>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Data Início:</strong> <?= date('d/m/Y', strtotime($remissao['data_inicio'])) ?><br>
                                <strong>Data Fim:</strong> <?= $remissao['data_fim'] ? date('d/m/Y', strtotime($remissao['data_fim'])) : 'Em andamento' ?>
                            </div>
                            <div class="col-md-4">
                                <form method="POST" action="/gestor/remissoes/atualizar-dias" class="d-flex align-items-end gap-2">
                                    <input type="hidden" name="remissao_id" value="<?= $remissao['id'] ?>">
                                    <input type="hidden" name="apenado_id" value="<?= $apenado['id'] ?>">
                                    <div>
                                        <label class="form-label small mb-1">
                                            <?= ($remissao['tipo_calculo'] ?? 'trabalho') === 'estudo' ? 'Horas de Estudo' : 'Dias Trabalhados' ?>
                                        </label>
                                        <input type="number" name="dias_trabalhados" class="form-control form-control-sm" 
                                               value="<?= $remissao['dias_trabalhados'] ?>" min="0" style="width: 100px;">
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-save"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-4 text-end">
                                <form method="POST" action="/gestor/remissoes/excluir/<?= $remissao['id'] ?>" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Excluir esta remissão?')">
                                        <i class="bi bi-trash"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-warning mb-3">
                            <i class="bi bi-hourglass-split"></i>
                            <strong>Processo aguardando aprovação.</strong> A contagem de dias iniciará após o parecer favorável do Diretor da Unidade (Setor 6).
                        </div>
                        <div class="text-end mb-3">
                            <form method="POST" action="/gestor/remissoes/excluir/<?= $remissao['id'] ?>" class="d-inline">
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Excluir esta remissão?')">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                        
                        <h6><i class="bi bi-diagram-3"></i> Linha do Tempo - Aprovação dos Setores</h6>
                        
                        <!-- Timeline Visual -->
                        <div class="timeline-container my-4">
                            <div class="d-flex align-items-center justify-content-between position-relative">
                                <div class="timeline-line"></div>
                                <?php 
                                $totalSetores = count($remissao['formularios']);
                                foreach ($remissao['formularios'] as $idx => $form): 
                                    $isPreenchido = $form['status'] === 'preenchido';
                                    $isParecer = isset($form['parecer']);
                                ?>
                                <div class="timeline-item text-center" style="z-index: 1;">
                                    <div class="timeline-point <?= $isPreenchido ? ($form['parecer'] == 'favoravel' ? 'bg-success' : 'bg-danger') : 'bg-secondary' ?>">
                                        <?php if ($isPreenchido): ?>
                                        <i class="bi bi-check-lg text-white"></i>
                                        <?php else: ?>
                                        <span class="text-white"><?= $idx + 1 ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="timeline-content mt-2">
                                        <small class="fw-bold d-block" style="max-width: 120px; margin: 0 auto;">
                                            <?= htmlspecialchars($form['setor_nome']) ?>
                                        </small>
                                        <?php if ($isPreenchido): ?>
                                        <small class="text-muted d-block">
                                            <?= date('d/m H:i', strtotime($form['preenchido_em'])) ?>
                                        </small>
                                        <small class="text-muted d-block">
                                            <?= htmlspecialchars($form['usuario_nome'] ?? 'Externo') ?>
                                        </small>
                                        <span class="badge <?= $form['parecer'] == 'favoravel' ? 'bg-success' : 'bg-danger' ?> mt-1">
                                            <?= $form['parecer'] == 'favoravel' ? 'Favorável' : 'Não Favorável' ?>
                                        </span>
                                        <?php else: ?>
                                        <span class="badge bg-warning text-dark mt-1">Pendente</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <style>
                        .timeline-container {
                            padding: 20px 10px;
                            overflow-x: auto;
                        }
                        .timeline-line {
                            position: absolute;
                            top: 20px;
                            left: 40px;
                            right: 40px;
                            height: 4px;
                            background: linear-gradient(to right, #28a745, #ffc107, #6c757d);
                            border-radius: 2px;
                        }
                        .timeline-item {
                            flex: 1;
                            min-width: 100px;
                        }
                        .timeline-point {
                            width: 40px;
                            height: 40px;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto;
                            font-weight: bold;
                            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
                        }
                        </style>
                        
                        <hr>
                        <h6><i class="bi bi-link-45deg"></i> Links para Preenchimento</h6>
                        <div class="row">
                            <?php foreach ($remissao['formularios'] as $form): ?>
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center justify-content-between p-2 border rounded">
                                    <div>
                                        <small class="fw-bold"><?= htmlspecialchars($form['setor_nome']) ?></small>
                                        <?php if ($form['status'] === 'preenchido'): ?>
                                        <span class="badge bg-success ms-2"><i class="bi bi-check"></i></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($form['status'] !== 'preenchido'): ?>
                                    <button class="btn btn-sm btn-outline-primary" 
                                            onclick="copyLink('/setor/<?= $form['token'] ?>')">
                                        <i class="bi bi-link"></i> Link
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="novaRemissaoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/gestor/remissoes/salvar">
                <input type="hidden" name="apenado_id" value="<?= $apenado['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-lg"></i> Nova Remissão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        A contagem de dias iniciará a partir do parecer favorável do Diretor da Unidade.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Remissão *</label>
                        <select name="tipo_remissao_id" class="form-select" required>
                            <option value="">Selecione o tipo</option>
                            <?php foreach ($tipos as $id => $nome): ?>
                            <option value="<?= $id ?>"><?= htmlspecialchars($nome) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Iniciar Processo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copyLink(link) {
    navigator.clipboard.writeText(link).then(() => {
        alert('Link copiado para a área de transferência!');
    });
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
