<?php $pageTitle = 'Logs de Preenchimento'; require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4"><i class="bi bi-journal-text"></i> Administração</h2>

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

<div class="card">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <strong><i class="bi bi-clock-history"></i> Histórico de Preenchimentos</strong>
            <span class="badge bg-primary"><?= count($logs) ?> registro(s)</span>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($logs)): ?>
        <p class="text-muted text-center">Nenhum formulário preenchido ainda.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Apenado</th>
                        <th>Matrícula</th>
                        <th>Unidade</th>
                        <th>Setor</th>
                        <th>Parecer</th>
                        <th>Assinado por</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td>
                            <small>
                                <i class="bi bi-calendar"></i> <?= date('d/m/Y', strtotime($log['preenchido_em'])) ?><br>
                                <i class="bi bi-clock"></i> <?= date('H:i:s', strtotime($log['preenchido_em'])) ?>
                            </small>
                        </td>
                        <td><?= htmlspecialchars($log['apenado_nome'] ?? '-') ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($log['matricula'] ?? '-') ?></span></td>
                        <td><?= htmlspecialchars($log['unidade_nome'] ?? '-') ?></td>
                        <td>
                            <span class="badge bg-info"><?= htmlspecialchars($log['setor_nome'] ?? '-') ?></span>
                        </td>
                        <td>
                            <?php if ($log['parecer'] == 'favoravel'): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Favorável</span>
                            <?php else: ?>
                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Não Favorável</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($log['usuario_nome'] ?? 'Usuário externo') ?></strong>
                            <?php if ($log['usuario_email']): ?>
                            <br><small class="text-muted"><?= htmlspecialchars($log['usuario_email']) ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if (!empty($log['observacoes'])): ?>
                    <tr class="table-light">
                        <td colspan="7">
                            <small><strong>Observações:</strong> <?= htmlspecialchars($log['observacoes']) ?></small>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
