<?php $pageTitle = 'Usuários'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Usuários</h2>
    <div>
        <button class="btn btn-outline-secondary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-upload"></i> Importar CSV
        </button>
        <a href="/admin/usuarios/novo" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo Usuário
        </a>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="/admin/unidades"><i class="bi bi-building"></i> Unidades</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="/admin/usuarios"><i class="bi bi-people"></i> Usuários</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/admin/formularios"><i class="bi bi-ui-checks"></i> Formulários</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/admin/tipos-remissao"><i class="bi bi-calculator"></i> Tipos de Remissão</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/admin/logs"><i class="bi bi-journal-text"></i> Logs</a>
    </li>
</ul>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Perfil</th>
                        <th>Unidade</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                    <tr><td colspan="5" class="text-center text-muted">Nenhum usuário cadastrado</td></tr>
                    <?php else: ?>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= htmlspecialchars($usuario['nome']) ?></td>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                        <td>
                            <?php
                            $perfilColors = [
                                'administrativo' => 'danger',
                                'superintendente' => 'warning',
                                'gestor' => 'primary',
                                'setor' => 'info'
                            ];
                            $color = $perfilColors[$usuario['perfil']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $color ?>"><?= ucfirst($usuario['perfil']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($usuario['unidade_nome'] ?? '-') ?></td>
                        <td>
                            <a href="/admin/usuarios/editar/<?= $usuario['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/admin/usuarios/excluir/<?= $usuario['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Tem certeza que deseja excluir este usuário?')">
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

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin/usuarios/importar" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Importar Usuários via CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">O arquivo CSV deve conter as colunas: Nome;Email;Senha;Perfil;UnidadeID;SetorID</p>
                    <input type="file" name="csv" class="form-control" accept=".csv" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Importar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
