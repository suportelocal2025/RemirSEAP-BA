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
                <h4><?= date('d/m/Y', strtotime($apenado['data_entrada'])) ?></h4>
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
                        <span class="text-muted me-3">
                            Início: <?= date('d/m/Y', strtotime($remissao['data_inicio'])) ?>
                        </span>
                        <span class="badge bg-info"><?= $remissao['dias_trabalhados'] ?> dias trabalhados</span>
                        <span class="badge bg-success ms-2"><?= floor($remissao['dias_trabalhados'] / 3) ?> dias remidos</span>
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
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Data Início:</strong> <?= date('d/m/Y', strtotime($remissao['data_inicio'])) ?><br>
                                <strong>Data Fim:</strong> <?= $remissao['data_fim'] ? date('d/m/Y', strtotime($remissao['data_fim'])) : 'Em andamento' ?>
                            </div>
                            <div class="col-md-6 text-end">
                                <form method="POST" action="/gestor/remissoes/excluir/<?= $remissao['id'] ?>" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Excluir esta remissão?')">
                                        <i class="bi bi-trash"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <h6><i class="bi bi-file-text"></i> Formulários dos Setores</h6>
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Setor</th><th>Status</th><th>Link</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($remissao['formularios'] as $form): ?>
                                <tr>
                                    <td><?= htmlspecialchars($form['setor_nome']) ?></td>
                                    <td>
                                        <?php if ($form['status'] === 'preenchido'): ?>
                                        <span class="badge bg-success"><i class="bi bi-check"></i> Preenchido</span>
                                        <?php else: ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pendente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-secondary" 
                                                onclick="copyLink('<?= APP_URL ?>/setor/<?= $form['token'] ?>')">
                                            <i class="bi bi-link"></i> Copiar Link
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
                    <div class="mb-3">
                        <label class="form-label">Tipo de Remissão *</label>
                        <select name="tipo_remissao_id" class="form-select" required>
                            <option value="">Selecione o tipo</option>
                            <?php foreach ($tipos as $id => $nome): ?>
                            <option value="<?= $id ?>"><?= htmlspecialchars($nome) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Data Início *</label>
                            <input type="date" name="data_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Data Fim</label>
                            <input type="date" name="data_fim" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dias Trabalhados</label>
                        <input type="number" name="dias_trabalhados" class="form-control" value="0" min="0">
                        <small class="text-muted">A cada 3 dias trabalhados = 1 dia de pena abatido</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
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
