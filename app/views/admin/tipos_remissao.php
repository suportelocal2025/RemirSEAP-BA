<?php $pageTitle = 'Tipos de Remissão'; require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> Administração</h2>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?= $activeTab == 'unidades' ? 'active' : '' ?>" href="/admin/unidades">
            <i class="bi bi-building"></i> Unidades
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $activeTab == 'usuarios' ? 'active' : '' ?>" href="/admin/usuarios">
            <i class="bi bi-people"></i> Usuários
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $activeTab == 'formularios' ? 'active' : '' ?>" href="/admin/formularios">
            <i class="bi bi-ui-checks"></i> Formulários
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $activeTab == 'tipos' ? 'active' : '' ?>" href="/admin/tipos-remissao">
            <i class="bi bi-calculator"></i> Tipos de Remissão
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $activeTab == 'logs' ? 'active' : '' ?>" href="/admin/logs">
            <i class="bi bi-journal-text"></i> Logs
        </a>
    </li>
</ul>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i>
    Configure as regras de cálculo para cada tipo de remissão. 
    <br><strong>Trabalho:</strong> 3 dias trabalhados = 1 dia de pena abatido (padrão)
    <br><strong>Estudo/Leitura:</strong> 12 horas de estudo = 1 dia de pena abatido
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Tipos de Remissão</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Tipo de Cálculo</th>
                        <th>Regra</th>
                        <th width="120">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tipos as $tipo): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= $tipo['id'] ?></span></td>
                        <td><?= htmlspecialchars($tipo['nome']) ?></td>
                        <td>
                            <?php if (($tipo['tipo_calculo'] ?? 'trabalho') === 'estudo'): ?>
                            <span class="badge bg-info"><i class="bi bi-book"></i> Estudo/Leitura</span>
                            <?php else: ?>
                            <span class="badge bg-success"><i class="bi bi-hammer"></i> Trabalho</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= $tipo['dias_por_remissao'] ?? 3 ?></strong> 
                            <?= ($tipo['tipo_calculo'] ?? 'trabalho') === 'estudo' ? 'horas' : 'dias' ?> 
                            = 1 dia abatido
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" data-bs-target="#editarTipoModal"
                                    onclick="editarTipo(<?= $tipo['id'] ?>, <?= $tipo['dias_por_remissao'] ?? 3 ?>, '<?= $tipo['tipo_calculo'] ?? 'trabalho' ?>')">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="editarTipoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin/tipos-remissao/salvar">
                <input type="hidden" name="id" id="tipoId">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Editar Regra de Cálculo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tipo de Cálculo</label>
                        <select name="tipo_calculo" id="tipoCalculo" class="form-select" required>
                            <option value="trabalho">Trabalho (dias trabalhados)</option>
                            <option value="estudo">Estudo/Leitura (horas)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantidade para 1 dia de abatimento</label>
                        <input type="number" name="dias_por_remissao" id="diasPorRemissao" class="form-control" min="1" required>
                        <div class="form-text" id="regraHelp">
                            Para trabalho: 3 dias trabalhados = 1 dia abatido (LEP Art. 126)
                        </div>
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
function editarTipo(id, diasPorRemissao, tipoCalculo) {
    document.getElementById('tipoId').value = id;
    document.getElementById('diasPorRemissao').value = diasPorRemissao;
    document.getElementById('tipoCalculo').value = tipoCalculo;
    atualizarHelp();
}

document.getElementById('tipoCalculo').addEventListener('change', atualizarHelp);

function atualizarHelp() {
    const tipo = document.getElementById('tipoCalculo').value;
    const help = document.getElementById('regraHelp');
    if (tipo === 'estudo') {
        help.innerHTML = 'Para estudo/leitura: 12 horas = 1 dia abatido (LEP Art. 126)';
    } else {
        help.innerHTML = 'Para trabalho: 3 dias trabalhados = 1 dia abatido (LEP Art. 126)';
    }
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
