<?php $pageTitle = 'Gestão de Apenados'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-person-badge"></i> Gestão de Apenados</h2>
        <?php if ($unidade): ?>
        <p class="text-muted mb-0">Unidade: <?= htmlspecialchars($unidade['nome']) ?></p>
        <?php endif; ?>
    </div>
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

<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#novoApenadoModal">
        <i class="bi bi-plus-lg"></i> Add Apenado
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nome</th>
                        <th>Status</th>
                        <th>Dias Trabalhados</th>
                        <th>Dias Remidos</th>
                        <th>Unidade</th>
                        <th width="180">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($apenados)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Nenhum apenado cadastrado</td></tr>
                    <?php else: ?>
                    <?php 
                    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
                    foreach ($apenados as $apenado): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($apenado['matricula']) ?></span></td>
                        <td><?= htmlspecialchars($apenado['nome']) ?></td>
                        <td>
                            <?php if (!empty($apenado['solicitacao_token'])): ?>
                                <?php if ($apenado['solicitacao_status'] === 'pendente'): ?>
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-hourglass-split"></i> Aguardando Parecer
                                </span>
                                <br><small class="text-muted"><?= htmlspecialchars($apenado['setor_solicitante_nome'] ?? '') ?></small>
                                <br>
                                <button type="button" class="btn btn-xs btn-outline-primary mt-1" 
                                        onclick="copiarLink('<?= $baseUrl ?>/solicitacao/<?= $apenado['solicitacao_token'] ?>')">
                                    <i class="bi bi-clipboard"></i> Copiar Link
                                </button>
                                <?php elseif ($apenado['solicitacao_status'] === 'favoravel'): ?>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Em Andamento
                                </span>
                                <?php else: ?>
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Não Favorável
                                </span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-secondary">-</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-info"><?= $apenado['total_dias_trabalhados'] ?? 0 ?></span></td>
                        <td>
                            <?php 
                            $diasRemidos = $apenado['total_dias_remidos'] ?? 0;
                            $badgeClass = $diasRemidos >= 30 ? 'bg-success' : 'bg-warning text-dark';
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= $diasRemidos ?></span>
                        </td>
                        <td><?= htmlspecialchars($apenado['unidade_nome'] ?? '-') ?></td>
                        <td>
                            <a href="/gestor/apenados/detalhes/<?= $apenado['id'] ?>" class="btn btn-sm btn-outline-info" title="Detalhes">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/gestor/apenados/editar/<?= $apenado['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/gestor/apenados/excluir/<?= $apenado['id'] ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                               onclick="return confirm('Tem certeza que deseja excluir este apenado?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Novo Apenado Simplificado -->
<div class="modal fade" id="novoApenadoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus"></i> Novo Apenado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/gestor/apenados/salvar-rapido">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Cadastro inicial. O processo só será iniciado após o setor solicitante dar parecer favorável.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nome Completo *</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Matrícula / Prontuário *</label>
                        <input type="text" name="matricula" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Setor Solicitante *</label>
                        <select name="setor_solicitante_id" class="form-select" required>
                            <option value="">Selecione o setor que solicitou</option>
                            <?php 
                            $setoresLista = Setor::getSetores();
                            foreach ($setoresLista as $setorId => $setorNome): ?>
                            <option value="<?= $setorId ?>"><?= htmlspecialchars($setorNome) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">O setor selecionado deverá dar parecer favorável para iniciar o processo.</div>
                    </div>
                    
                    <?php if (!$unidade): ?>
                    <div class="mb-3">
                        <label class="form-label">Unidade Prisional</label>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Cadastrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copiarLink(link) {
    navigator.clipboard.writeText(link).then(function() {
        alert('Link copiado para a área de transferência!');
    }).catch(function() {
        prompt('Copie o link:', link);
    });
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
