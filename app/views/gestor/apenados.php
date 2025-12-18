<?php $pageTitle = 'Gestão de Apenados'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0"><i class="bi bi-person-badge text-primary"></i> Gestão de Apenados</h2>
        <?php if ($unidade): ?>
        <small class="text-muted">Unidade: <?= htmlspecialchars($unidade['nome']) ?></small>
        <?php endif; ?>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#novoApenadoModal">
        <i class="bi bi-plus-lg"></i> Novo Apenado
    </button>
</div>

<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" href="/gestor/apenados">
            <i class="bi bi-person-badge"></i> Apenados
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/gestor/formularios">
            <i class="bi bi-file-earmark-text"></i> Formulários
        </a>
    </li>
</ul>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Total de Apenados</p>
                        <h2 class="mb-0 fw-bold"><?= count($apenados) ?></h2>
                    </div>
                    <div class="dashboard-icon bg-primary-subtle">
                        <i class="bi bi-people text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Em Processo de Remissão</p>
                        <h2 class="mb-0 fw-bold"><?= count(array_filter($apenados, fn($a) => ($a['total_remissoes'] ?? 0) > 0)) ?></h2>
                    </div>
                    <div class="dashboard-icon bg-info-subtle">
                        <i class="bi bi-clock-history text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Com 30+ Dias Remidos</p>
                        <h2 class="mb-0 fw-bold"><?= count(array_filter($apenados, fn($a) => ($a['total_dias_remidos'] ?? 0) >= 30)) ?></h2>
                    </div>
                    <div class="dashboard-icon bg-success-subtle">
                        <i class="bi bi-check-circle text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-list-ul text-primary me-2"></i>Lista de Apenados</h5>
        <small class="text-muted"><?= count($apenados) ?> registro(s)</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Matrícula</th>
                        <th>Nome</th>
                        <th class="text-center">Remissões</th>
                        <th class="text-center">Dias/Horas</th>
                        <th class="text-center">Dias Remidos</th>
                        <th>Unidade</th>
                        <th class="text-center" style="width: 140px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($apenados)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Nenhum apenado cadastrado</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($apenados as $apenado): ?>
                    <tr>
                        <td class="ps-3">
                            <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($apenado['matricula']) ?></span>
                        </td>
                        <td>
                            <a href="/gestor/apenados/detalhes/<?= $apenado['id'] ?>" class="text-decoration-none fw-medium">
                                <?= htmlspecialchars($apenado['nome']) ?>
                            </a>
                        </td>
                        <td class="text-center">
                            <?php $totalRemissoes = $apenado['total_remissoes'] ?? 0; ?>
                            <?php if ($totalRemissoes > 0): ?>
                            <span class="badge bg-primary rounded-pill"><?= $totalRemissoes ?></span>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php $diasTrab = $apenado['total_dias_trabalhados'] ?? 0; ?>
                            <?php if ($diasTrab > 0): ?>
                            <span class="fw-medium"><?= $diasTrab ?></span>
                            <?php else: ?>
                            <span class="text-muted">0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php 
                            $diasRemidos = $apenado['total_dias_remidos'] ?? 0;
                            if ($diasRemidos >= 30): ?>
                            <span class="badge bg-success rounded-pill px-3"><?= $diasRemidos ?></span>
                            <?php elseif ($diasRemidos > 0): ?>
                            <span class="badge bg-warning text-dark rounded-pill px-3"><?= $diasRemidos ?></span>
                            <?php else: ?>
                            <span class="text-muted">0</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted"><?= htmlspecialchars($apenado['unidade_nome'] ?? '-') ?></small>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="/gestor/apenados/detalhes/<?= $apenado['id'] ?>" class="btn btn-outline-primary" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="/gestor/apenados/editar/<?= $apenado['id'] ?>" class="btn btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/gestor/apenados/excluir/<?= $apenado['id'] ?>" class="btn btn-outline-danger" title="Excluir"
                                   onclick="return confirm('Tem certeza que deseja excluir este apenado e todos os seus processos de remissão?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="novoApenadoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold"><i class="bi bi-person-plus text-primary"></i> Novo Apenado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/gestor/apenados/salvar-rapido">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nome Completo <span class="text-danger">*</span></label>
                        <input type="text" name="nome" class="form-control" placeholder="Digite o nome completo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Matrícula / Prontuário <span class="text-danger">*</span></label>
                        <input type="text" name="matricula" class="form-control" placeholder="Ex: 12345" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Setor Solicitante <span class="text-danger">*</span></label>
                        <select name="setor_solicitante_id" class="form-select" required>
                            <option value="">Selecione o setor</option>
                            <?php 
                            $setoresLista = Setor::getSetores();
                            foreach ($setoresLista as $setorId => $setorNome): ?>
                            <option value="<?= $setorId ?>"><?= htmlspecialchars($setorNome) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">O setor selecionado deverá dar parecer favorável.</div>
                    </div>
                    
                    <?php if (!$unidade): ?>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Unidade Prisional</label>
                        <select name="unidade_id" class="form-select">
                            <?php 
                            $unidadeModel = new Unidade();
                            $unidades = $unidadeModel->findAll();
                            foreach ($unidades as $u): ?>
                            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Cadastrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
