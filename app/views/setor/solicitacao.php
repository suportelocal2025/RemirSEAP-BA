<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitacao de Remissao - <?= htmlspecialchars($solicitacao['setor_nome']) ?> - SiSRemir-BA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">
                <i class="bi bi-building"></i> SiSRemir-BA - <?= htmlspecialchars($solicitacao['setor_nome']) ?>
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
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Solicitacao de Inclusao em Remissao</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Dados do Apenado</h6>
                        <p class="mb-1"><strong>Nome:</strong> <?= htmlspecialchars($solicitacao['apenado_nome'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Matricula:</strong> <?= htmlspecialchars($solicitacao['matricula'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Unidade:</strong> <?= htmlspecialchars($solicitacao['unidade_nome'] ?? '-') ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Setor Solicitante</h6>
                        <p class="mb-1"><?= htmlspecialchars($solicitacao['setor_nome']) ?></p>
                        <p class="mb-1"><strong>Data da Solicitacao:</strong> <?= date('d/m/Y H:i', strtotime($solicitacao['created_at'])) ?></p>
                    </div>
                </div>

                <?php if ($solicitacao['status'] !== 'pendente'): ?>
                <div class="alert <?= $solicitacao['status'] === 'favoravel' ? 'alert-success' : 'alert-danger' ?>">
                    <h5>
                        <?php if ($solicitacao['status'] === 'favoravel'): ?>
                        <i class="bi bi-check-circle"></i> Parecer Favoravel
                        <?php else: ?>
                        <i class="bi bi-x-circle"></i> Parecer Nao Favoravel
                        <?php endif; ?>
                    </h5>
                    <hr>
                    <p><strong>Responsavel:</strong> <?= htmlspecialchars($solicitacao['preenchido_por_usuario']) ?></p>
                    <p><strong>Data/Hora:</strong> <?= date('d/m/Y H:i:s', strtotime($solicitacao['preenchido_em'])) ?></p>
                    <?php if ($solicitacao['observacoes']): ?>
                    <p><strong>Observacoes:</strong> <?= htmlspecialchars($solicitacao['observacoes']) ?></p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                
                <?php if (!$credenciais): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Atencao:</strong> Este setor ainda nao possui credenciais de acesso configuradas. 
                    O gestor deve configurar o usuario e senha na aba Formularios.
                </div>
                <?php else: ?>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    Para dar o parecer, voce deve informar o usuario e senha do setor para autenticacao.
                </div>
                
                <form method="POST" action="/solicitacao/salvar">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($solicitacao['token']) ?>">
                    
                    <div class="mb-4">
                        <label class="form-label"><strong>Parecer *</strong></label>
                        <div class="row">
                            <div class="col-6">
                                <div class="card h-100 border-success">
                                    <div class="card-body text-center">
                                        <div class="form-check">
                                            <input type="radio" name="parecer" value="favoravel" id="parecerFavoravel" class="form-check-input" required>
                                            <label class="form-check-label text-success" for="parecerFavoravel">
                                                <i class="bi bi-check-circle-fill fs-1 d-block mb-2"></i>
                                                <strong>Favoravel</strong>
                                                <div class="small text-muted">O processo de remissao sera iniciado</div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card h-100 border-danger">
                                    <div class="card-body text-center">
                                        <div class="form-check">
                                            <input type="radio" name="parecer" value="nao_favoravel" id="parecerNaoFavoravel" class="form-check-input" required>
                                            <label class="form-check-label text-danger" for="parecerNaoFavoravel">
                                                <i class="bi bi-x-circle-fill fs-1 d-block mb-2"></i>
                                                <strong>Nao Favoravel</strong>
                                                <div class="small text-muted">O processo nao sera iniciado</div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observacoes</label>
                        <textarea name="observacoes" class="form-control" rows="3" 
                                  placeholder="Digite observacoes adicionais se necessario"></textarea>
                    </div>
                    
                    <div class="card bg-light mb-4">
                        <div class="card-header">
                            <i class="bi bi-shield-lock"></i> Autenticacao do Setor
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">Informe as credenciais do setor para confirmar o parecer.</p>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Usuario *</label>
                                    <input type="text" name="usuario" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Senha *</label>
                                    <input type="password" name="senha" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-check-lg"></i> Confirmar Parecer
                    </button>
                </form>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
