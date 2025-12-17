<?php $pageTitle = 'Unidades Prisionais'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-building"></i> Unidades Prisionais</h2>
    <div>
        <button class="btn btn-outline-secondary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-upload"></i> Importar CSV
        </button>
        <a href="/admin/unidades/nova" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nova Unidade
        </a>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" href="/admin/unidades"><i class="bi bi-building"></i> Unidades</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/admin/usuarios"><i class="bi bi-people"></i> Usuários</a>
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
                        <th>Código</th>
                        <th>Nome</th>
                        <th>Gestor</th>
                        <th>Apenados</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($unidades)): ?>
                    <tr><td colspan="5" class="text-center text-muted">Nenhuma unidade cadastrada</td></tr>
                    <?php else: ?>
                    <?php foreach ($unidades as $unidade): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($unidade['codigo']) ?></span></td>
                        <td><?= htmlspecialchars($unidade['nome']) ?></td>
                        <td>
                            <?php 
                            $gestor = array_filter($gestores, fn($g) => $g['id'] == $unidade['gestor_id']);
                            echo $gestor ? htmlspecialchars(reset($gestor)['nome']) : '<span class="text-muted">Não definido</span>';
                            ?>
                        </td>
                        <td><span class="badge bg-info"><?= $unidade['total_apenados'] ?? 0 ?></span></td>
                        <td>
                            <a href="/admin/unidades/editar/<?= $unidade['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/admin/unidades/excluir/<?= $unidade['id'] ?>" class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Tem certeza que deseja excluir esta unidade?')">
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
            <form method="POST" action="/admin/unidades/importar" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Importar Unidades via CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">O arquivo CSV deve conter as colunas: Nome;Código</p>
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
