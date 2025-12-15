<?php $pageTitle = 'Relatórios'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-earmark-pdf"></i> Relatórios - Apenados com 30+ Dias Remidos</h2>
    <a href="/superintendente/pdf-lista" target="_blank" class="btn btn-danger">
        <i class="bi bi-file-pdf"></i> Gerar PDF da Lista
    </a>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i>
    Esta lista contém todos os apenados com 30 ou mais dias de pena remidos, prontos para envio ao Juiz da Vara de Execuções Penais.
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nome</th>
                        <th>Unidade</th>
                        <th>Dias Trabalhados</th>
                        <th>Dias Remidos</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($apenados)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Nenhum apenado com 30+ dias remidos</td></tr>
                    <?php else: ?>
                    <?php foreach ($apenados as $apenado): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($apenado['matricula']) ?></span></td>
                        <td><?= htmlspecialchars($apenado['nome']) ?></td>
                        <td><?= htmlspecialchars($apenado['unidade_nome'] ?? '-') ?></td>
                        <td><span class="badge bg-info"><?= $apenado['total_dias_trabalhados'] ?? 0 ?></span></td>
                        <td><span class="badge bg-success"><?= $apenado['total_dias_remidos'] ?? 0 ?></span></td>
                        <td>
                            <a href="/superintendente/pdf/<?= $apenado['id'] ?>" target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-file-pdf"></i> PDF Individual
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
