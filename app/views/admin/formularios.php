<?php $pageTitle = 'Configuração de Formulários'; require __DIR__ . '/../layouts/header.php'; ?>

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
    Configure os campos que cada setor técnico deve preencher nos formulários de remissão.
</div>

<?php foreach ($setores as $setorId => $setorNome): ?>
<div class="card mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-building"></i> <?= htmlspecialchars($setorNome) ?>
            <?php if (!empty($credenciaisPorSetor[$setorId])): ?>
            <span class="badge bg-success ms-2"><i class="bi bi-person-check"></i> Usuário vinculado</span>
            <?php else: ?>
            <span class="badge bg-warning text-dark ms-2"><i class="bi bi-person-x"></i> Sem usuário</span>
            <?php endif; ?>
        </h5>
        <div>
            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#credenciaisModal" 
                    onclick="setCredenciaisSetor(<?= $setorId ?>, '<?= htmlspecialchars($credenciaisPorSetor[$setorId]['usuario'] ?? '') ?>')">
                <i class="bi bi-key"></i> Credenciais
            </button>
            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#novoCampoModal" 
                    onclick="setSetorId(<?= $setorId ?>)">
                <i class="bi bi-plus-lg"></i> Adicionar Campo
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($camposPorSetor[$setorId])): ?>
        <p class="text-muted mb-0">Nenhum campo configurado. Apenas parecer (Favorável/Não Favorável) e observações serão coletados.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Ordem</th>
                        <th>Nome do Campo</th>
                        <th>Tipo</th>
                        <th>Obrigatório</th>
                        <th>Opções</th>
                        <th width="100">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($camposPorSetor[$setorId] as $campo): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= $campo['ordem'] ?></span></td>
                        <td><?= htmlspecialchars($campo['nome']) ?></td>
                        <td><span class="badge bg-info"><?= $tiposCampo[$campo['tipo']] ?? $campo['tipo'] ?></span></td>
                        <td>
                            <?php if ($campo['obrigatorio']): ?>
                            <span class="badge bg-danger">Sim</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Não</span>
                            <?php endif; ?>
                        </td>
                        <td><small class="text-muted"><?= htmlspecialchars($campo['opcoes'] ?? '-') ?></small></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    onclick="editarCampo(<?= htmlspecialchars(json_encode($campo)) ?>)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="/admin/formularios/campo/excluir/<?= $campo['id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Excluir este campo?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Novo/Editar Campo -->
<div class="modal fade" id="novoCampoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-ui-checks"></i> <span id="modalTitle">Novo Campo</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/formularios/campo/salvar">
                <input type="hidden" name="id" id="campoId">
                <input type="hidden" name="setor_id" id="campoSetorId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome do Campo *</label>
                        <input type="text" name="nome" id="campoNome" class="form-control" required
                               placeholder="Ex: Histórico Disciplinar">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo *</label>
                            <select name="tipo" id="campoTipo" class="form-select" required onchange="toggleOpcoes()">
                                <?php foreach ($tiposCampo as $valor => $label): ?>
                                <option value="<?= $valor ?>"><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ordem</label>
                            <input type="number" name="ordem" id="campoOrdem" class="form-control" value="0">
                        </div>
                    </div>
                    
                    <div class="mb-3" id="opcoesContainer" style="display: none;">
                        <label class="form-label">Opções (separar por vírgula)</label>
                        <input type="text" name="opcoes" id="campoOpcoes" class="form-control"
                               placeholder="Ex: Sim,Não,Não Aplicável">
                        <small class="text-muted">Para campos do tipo Seleção ou Escolha única</small>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" name="obrigatorio" id="campoObrigatorio" class="form-check-input">
                        <label class="form-check-label" for="campoObrigatorio">Campo obrigatório</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Credenciais do Setor -->
<div class="modal fade" id="credenciaisModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-key"></i> Credenciais do Setor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/formularios/credenciais/salvar">
                <input type="hidden" name="setor_id" id="credSetorId">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Defina o usuário e senha que o setor usará para autenticar ao dar parecer nas solicitações.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuário *</label>
                        <input type="text" name="usuario" id="credUsuario" class="form-control" required
                               placeholder="Ex: coord.seguranca">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha *</label>
                        <input type="text" name="senha" id="credSenha" class="form-control" required
                               placeholder="Defina uma senha">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Salvar Credenciais
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setSetorId(setorId) {
    document.getElementById('campoSetorId').value = setorId;
    document.getElementById('campoId').value = '';
    document.getElementById('campoNome').value = '';
    document.getElementById('campoTipo').value = 'text';
    document.getElementById('campoOrdem').value = 0;
    document.getElementById('campoOpcoes').value = '';
    document.getElementById('campoObrigatorio').checked = false;
    document.getElementById('modalTitle').textContent = 'Novo Campo';
    toggleOpcoes();
}

function setCredenciaisSetor(setorId, usuario) {
    document.getElementById('credSetorId').value = setorId;
    document.getElementById('credUsuario').value = usuario;
    document.getElementById('credSenha').value = '';
}

function editarCampo(campo) {
    document.getElementById('campoId').value = campo.id;
    document.getElementById('campoSetorId').value = campo.setor_id;
    document.getElementById('campoNome').value = campo.nome;
    document.getElementById('campoTipo').value = campo.tipo;
    document.getElementById('campoOrdem').value = campo.ordem;
    document.getElementById('campoOpcoes').value = campo.opcoes || '';
    document.getElementById('campoObrigatorio').checked = campo.obrigatorio;
    document.getElementById('modalTitle').textContent = 'Editar Campo';
    toggleOpcoes();
    new bootstrap.Modal(document.getElementById('novoCampoModal')).show();
}

function toggleOpcoes() {
    const tipo = document.getElementById('campoTipo').value;
    const container = document.getElementById('opcoesContainer');
    if (tipo === 'select' || tipo === 'radio') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
