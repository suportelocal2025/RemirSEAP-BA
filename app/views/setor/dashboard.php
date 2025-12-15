<?php $pageTitle = 'Painel do Setor'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-clipboard-check"></i> <?= htmlspecialchars($setorNome) ?></h2>
        <p class="text-muted mb-0">Formulários pendentes e preenchidos</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Apenado</th>
                        <th>Matrícula</th>
                        <th>Tipo de Remissão</th>
                        <th>Unidade</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($formularios)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Nenhum formulário encontrado</td></tr>
                    <?php else: ?>
                    <?php foreach ($formularios as $form): ?>
                    <tr>
                        <td>
                            <?php if ($form['status'] === 'preenchido'): ?>
                            <span class="badge bg-success"><i class="bi bi-check"></i> Preenchido</span>
                            <?php else: ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pendente</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($form['apenado_nome']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($form['matricula']) ?></span></td>
                        <td><?= htmlspecialchars($form['tipo_remissao_nome']) ?></td>
                        <td><?= htmlspecialchars($form['unidade_nome'] ?? '-') ?></td>
                        <td>
                            <a href="/setor/<?= $form['token'] ?>" class="btn btn-sm btn-<?= $form['status'] === 'pendente' ? 'primary' : 'outline-secondary' ?>">
                                <i class="bi bi-<?= $form['status'] === 'pendente' ? 'pencil' : 'eye' ?>"></i>
                                <?= $form['status'] === 'pendente' ? 'Preencher' : 'Ver' ?>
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
