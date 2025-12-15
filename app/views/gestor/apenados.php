<?php $pageTitle = 'Apenados'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-person-badge"></i> Apenados em Remissão</h2>
        <?php if ($unidade): ?>
        <p class="text-muted mb-0">Unidade: <?= htmlspecialchars($unidade['nome']) ?></p>
        <?php endif; ?>
    </div>
    <a href="/gestor/apenados/novo" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Apenado
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nome</th>
                        <th>Data Entrada</th>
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
                    <?php foreach ($apenados as $apenado): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($apenado['matricula']) ?></span></td>
                        <td><?= htmlspecialchars($apenado['nome']) ?></td>
                        <td><?= date('d/m/Y', strtotime($apenado['data_entrada'])) ?></td>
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

<?php require __DIR__ . '/../layouts/footer.php'; ?>
