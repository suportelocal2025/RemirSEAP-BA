<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário - <?= htmlspecialchars($formulario['setor_nome']) ?> - SiSRemir-BA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">
                <i class="bi bi-building"></i> SiSRemir-BA - <?= htmlspecialchars($formulario['setor_nome']) ?>
            </span>
        </div>
    </nav>

    <div class="container py-4">
        <?php if ($success = flash('success')): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <?php if ($error = flash('error')): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Formulário de Parecer</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Dados do Apenado</h6>
                        <p class="mb-1"><strong>Nome:</strong> <?= htmlspecialchars($formulario['apenado_nome']) ?></p>
                        <p class="mb-1"><strong>Matrícula:</strong> <?= htmlspecialchars($formulario['matricula']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Tipo de Remissão</h6>
                        <p class="mb-1"><?= htmlspecialchars($formulario['tipo_remissao_nome']) ?></p>
                    </div>
                </div>

                <?php if ($formulario['status'] === 'preenchido'): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> Este formulário já foi preenchido.
                    <hr>
                    <strong>Parecer:</strong> <?= htmlspecialchars($formulario['parecer']) ?><br>
                    <strong>Observações:</strong> <?= htmlspecialchars($formulario['observacoes'] ?: 'Nenhuma') ?>
                </div>
                <?php else: ?>
                <form method="POST" action="/setor/salvar">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? $formulario['token'] ?? '') ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Parecer *</label>
                        <select name="parecer" class="form-select" required>
                            <option value="">Selecione</option>
                            <option value="Favorável">Favorável</option>
                            <option value="Desfavorável">Desfavorável</option>
                            <option value="Com ressalvas">Com ressalvas</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observações</label>
                        <textarea name="observacoes" class="form-control" rows="4" 
                                  placeholder="Digite observações adicionais se necessário"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Salvar Parecer
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
