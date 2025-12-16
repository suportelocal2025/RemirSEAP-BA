<?php $pageTitle = 'Detalhes do Formulário'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <a href="/gestor/formularios" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-check"></i> Formulário Preenchido
        </h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted">Apenado</h6>
                <p class="fs-5"><?= htmlspecialchars($formulario['apenado_nome'] ?? '-') ?></p>
            </div>
            <div class="col-md-3">
                <h6 class="text-muted">Matrícula</h6>
                <p><span class="badge bg-secondary fs-6"><?= htmlspecialchars($formulario['matricula'] ?? '-') ?></span></p>
            </div>
            <div class="col-md-3">
                <h6 class="text-muted">Unidade</h6>
                <p><?= htmlspecialchars($formulario['unidade_nome'] ?? '-') ?></p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted">Setor</h6>
                <p class="fs-5"><i class="bi bi-building"></i> <?= htmlspecialchars($formulario['setor_nome'] ?? '-') ?></p>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted">Tipo de Remissão</h6>
                <p><?= htmlspecialchars($formulario['tipo_remissao_nome'] ?? '-') ?></p>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-12">
                <h6 class="text-muted">Parecer</h6>
                <div class="alert <?= $formulario['parecer'] == 'favoravel' ? 'alert-success' : 'alert-danger' ?>">
                    <strong>
                        <?php if ($formulario['parecer'] == 'favoravel'): ?>
                        <i class="bi bi-check-circle"></i> FAVORÁVEL
                        <?php else: ?>
                        <i class="bi bi-x-circle"></i> NÃO FAVORÁVEL
                        <?php endif; ?>
                    </strong>
                </div>
            </div>
        </div>

        <?php if (!empty($formulario['observacoes'])): ?>
        <div class="row mb-4">
            <div class="col-md-12">
                <h6 class="text-muted">Observações</h6>
                <div class="border rounded p-3 bg-light">
                    <?= nl2br(htmlspecialchars($formulario['observacoes'])) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <h6 class="text-muted">Data de Preenchimento</h6>
                <p><?= $formulario['preenchido_em'] ? date('d/m/Y H:i', strtotime($formulario['preenchido_em'])) : '-' ?></p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
