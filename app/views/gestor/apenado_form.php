<?php $pageTitle = ($apenado ? 'Editar' : 'Novo') . ' Apenado'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-badge"></i> <?= $apenado ? 'Editar Apenado' : 'Novo Apenado' ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/gestor/apenados/salvar">
                    <?php if ($apenado): ?>
                    <input type="hidden" name="id" value="<?= $apenado['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nome Completo *</label>
                        <input type="text" name="nome" class="form-control" 
                               value="<?= htmlspecialchars($apenado['nome'] ?? '') ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Matrícula / Prontuário *</label>
                            <input type="text" name="matricula" class="form-control" 
                                   value="<?= htmlspecialchars($apenado['matricula'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Data de Entrada *</label>
                            <input type="date" name="data_entrada" class="form-control" 
                                   value="<?= $apenado['data_entrada'] ?? '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Unidade Prisional</label>
                        <select name="unidade_id" class="form-select">
                            <?php foreach ($unidades as $unidade): ?>
                            <option value="<?= $unidade['id'] ?>" 
                                <?= ($apenado['unidade_id'] ?? getCurrentUser()['unidade_id']) == $unidade['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($unidade['nome']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Após cadastrar o apenado, você poderá adicionar os tipos de remissão na tela de detalhes.
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Salvar
                        </button>
                        <a href="/gestor/apenados" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
