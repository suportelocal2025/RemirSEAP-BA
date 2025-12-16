<?php $pageTitle = 'Formulários dos Setores'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-file-earmark-text"></i> Formulários dos Setores</h2>
        <?php if ($unidade): ?>
        <p class="text-muted mb-0">Unidade: <?= htmlspecialchars($unidade['nome']) ?></p>
        <?php endif; ?>
    </div>
</div>

<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link" href="/gestor/apenados">
            <i class="bi bi-person-badge"></i> Apenados
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="/gestor/formularios">
            <i class="bi bi-file-earmark-text"></i> Formulários
        </a>
    </li>
</ul>

<div class="row mb-4">
    <div class="col-md-6">
        <label class="form-label">Filtrar por Setor:</label>
        <select class="form-select" id="filtroSetor" onchange="filtrarSetor()">
            <option value="">Todos os Setores</option>
            <?php foreach ($setores as $id => $nome): ?>
            <option value="<?= $id ?>" <?= ($filtroSetor ?? '') == $id ? 'selected' : '' ?>><?= htmlspecialchars($nome) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Filtrar por Status:</label>
        <select class="form-select" id="filtroStatus" onchange="filtrarSetor()">
            <option value="">Todos</option>
            <option value="pendente" <?= ($filtroStatus ?? '') == 'pendente' ? 'selected' : '' ?>>Pendentes</option>
            <option value="preenchido" <?= ($filtroStatus ?? '') == 'preenchido' ? 'selected' : '' ?>>Preenchidos</option>
        </select>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <strong><i class="bi bi-list-ul"></i> Lista de Formulários</strong>
            <span class="badge bg-primary"><?= count($formularios) ?> formulário(s)</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Apenado</th>
                        <th>Matrícula</th>
                        <th>Setor</th>
                        <th>Status</th>
                        <th>Usuário</th>
                        <th>Senha</th>
                        <th>Link</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($formularios)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Nenhum formulário encontrado</td></tr>
                    <?php else: ?>
                    <?php foreach ($formularios as $form): ?>
                    <tr>
                        <td><?= htmlspecialchars($form['apenado_nome'] ?? '-') ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($form['matricula'] ?? '-') ?></span></td>
                        <td><?= htmlspecialchars($form['setor_nome'] ?? '-') ?></td>
                        <td>
                            <?php if ($form['status'] == 'preenchido'): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Preenchido</span>
                            <?php else: ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pendente</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($form['status'] == 'pendente'): ?>
                            <code class="user-select-all"><?= htmlspecialchars($form['acesso_usuario'] ?? 'setor' . $form['setor_id']) ?></code>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($form['status'] == 'pendente'): ?>
                            <code class="user-select-all"><?= htmlspecialchars($form['acesso_senha'] ?? substr($form['token'], 0, 8)) ?></code>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($form['status'] == 'pendente'): ?>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    onclick="copiarLink('<?= $baseUrl ?>/setor/<?= $form['token'] ?>')">
                                <i class="bi bi-link-45deg"></i> Copiar
                            </button>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($form['status'] == 'pendente'): ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary" 
                                    data-bs-toggle="modal" data-bs-target="#editarAcessoModal"
                                    onclick="abrirEditarAcesso(<?= $form['id'] ?>, '<?= htmlspecialchars($form['acesso_usuario'] ?? '') ?>', '<?= htmlspecialchars($form['acesso_senha'] ?? '') ?>')">
                                <i class="bi bi-key"></i> Credenciais
                            </button>
                            <?php else: ?>
                            <a href="/gestor/formularios/ver/<?= $form['id'] ?>" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Editar Credenciais -->
<div class="modal fade" id="editarAcessoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-key"></i> Definir Credenciais de Acesso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/gestor/formularios/credenciais">
                <input type="hidden" name="formulario_id" id="editarFormularioId">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Defina o usuário e senha que o setor utilizará para acessar o formulário.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Usuário *</label>
                        <input type="text" name="acesso_usuario" id="editarUsuario" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Senha *</label>
                        <div class="input-group">
                            <input type="text" name="acesso_senha" id="editarSenha" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="gerarSenhaAleatoria()">
                                <i class="bi bi-shuffle"></i> Gerar
                            </button>
                        </div>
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

<script>
function filtrarSetor() {
    const setor = document.getElementById('filtroSetor').value;
    const status = document.getElementById('filtroStatus').value;
    let url = '/gestor/formularios?';
    if (setor) url += 'setor=' + setor + '&';
    if (status) url += 'status=' + status;
    window.location.href = url;
}

function copiarLink(link) {
    navigator.clipboard.writeText(link).then(() => {
        alert('Link copiado para a área de transferência!');
    });
}

function abrirEditarAcesso(id, usuario, senha) {
    document.getElementById('editarFormularioId').value = id;
    document.getElementById('editarUsuario').value = usuario || 'setor' + id;
    document.getElementById('editarSenha').value = senha || '';
}

function gerarSenhaAleatoria() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    let senha = '';
    for (let i = 0; i < 8; i++) {
        senha += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('editarSenha').value = senha;
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
