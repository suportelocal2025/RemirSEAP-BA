<?php $pageTitle = ($unidade ? 'Editar' : 'Nova') . ' Unidade'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-building"></i> <?= $unidade ? 'Editar Unidade' : 'Nova Unidade' ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/unidades/salvar">
                    <?php if ($unidade): ?>
                    <input type="hidden" name="id" value="<?= $unidade['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nome da Unidade *</label>
                        <input type="text" name="nome" class="form-control" 
                               value="<?= htmlspecialchars($unidade['nome'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Código da Unidade *</label>
                        <input type="text" name="codigo" class="form-control" 
                               value="<?= htmlspecialchars($unidade['codigo'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Gestor Responsável</label>
                        <select name="gestor_id" class="form-select">
                            <option value="">Selecione um gestor</option>
                            <?php foreach ($gestores as $gestor): ?>
                            <option value="<?= $gestor['id'] ?>" 
                                <?= ($unidade['gestor_id'] ?? '') == $gestor['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($gestor['nome']) ?> (<?= htmlspecialchars($gestor['email']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Salvar
                        </button>
                        <a href="/admin/unidades" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
