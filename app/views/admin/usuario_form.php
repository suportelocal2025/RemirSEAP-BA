<?php $pageTitle = ($usuario ? 'Editar' : 'Novo') . ' Usuário'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person"></i> <?= $usuario ? 'Editar Usuário' : 'Novo Usuário' ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/usuarios/salvar">
                    <?php if ($usuario): ?>
                    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nome Completo *</label>
                        <input type="text" name="nome" class="form-control" 
                               value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Senha <?= $usuario ? '(deixe em branco para manter)' : '*' ?></label>
                        <input type="password" name="senha" class="form-control" <?= $usuario ? '' : 'required' ?>>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Perfil *</label>
                        <select name="perfil" class="form-select" id="perfilSelect" required>
                            <option value="">Selecione</option>
                            <option value="administrativo" <?= ($usuario['perfil'] ?? '') == 'administrativo' ? 'selected' : '' ?>>Administrativo</option>
                            <option value="superintendente" <?= ($usuario['perfil'] ?? '') == 'superintendente' ? 'selected' : '' ?>>Superintendente</option>
                            <option value="gestor" <?= ($usuario['perfil'] ?? '') == 'gestor' ? 'selected' : '' ?>>Gestor de Unidade</option>
                            <option value="setor" <?= ($usuario['perfil'] ?? '') == 'setor' ? 'selected' : '' ?>>Setor Técnico</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="unidadeField">
                        <label class="form-label">Unidade Prisional</label>
                        <select name="unidade_id" class="form-select">
                            <option value="">Nenhuma</option>
                            <?php foreach ($unidades as $unidade): ?>
                            <option value="<?= $unidade['id'] ?>" 
                                <?= ($usuario['unidade_id'] ?? '') == $unidade['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($unidade['nome']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="setorField" style="display: none;">
                        <label class="form-label">Setor</label>
                        <select name="setor_id" class="form-select">
                            <option value="">Nenhum</option>
                            <?php foreach ($setores as $id => $nome): ?>
                            <option value="<?= $id ?>" 
                                <?= ($usuario['setor_id'] ?? '') == $id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($nome) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Salvar
                        </button>
                        <a href="/admin/usuarios" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('perfilSelect').addEventListener('change', function() {
    const setorField = document.getElementById('setorField');
    setorField.style.display = this.value === 'setor' ? 'block' : 'none';
});
document.getElementById('perfilSelect').dispatchEvent(new Event('change'));
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
