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
                    <strong>Parecer:</strong> 
                    <?php if ($formulario['parecer'] == 'favoravel'): ?>
                    <span class="badge bg-success">Favorável</span>
                    <?php else: ?>
                    <span class="badge bg-danger">Não Favorável</span>
                    <?php endif; ?>
                    <br>
                    <strong>Observações:</strong> <?= htmlspecialchars($formulario['observacoes'] ?: 'Nenhuma') ?>
                    
                    <?php if (!empty($respostasMap)): ?>
                    <hr>
                    <strong>Campos Preenchidos:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($camposConfigurados as $campo): ?>
                        <li><strong><?= htmlspecialchars($campo['nome']) ?>:</strong> <?= htmlspecialchars($respostasMap[$campo['id']] ?? '-') ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <form method="POST" action="/setor/salvar">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($formulario['token'] ?? '') ?>">
                    
                    <?php if (!empty($camposConfigurados)): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <strong><i class="bi bi-list-check"></i> Campos do Setor</strong>
                        </div>
                        <div class="card-body">
                            <?php foreach ($camposConfigurados as $campo): ?>
                            <div class="mb-3">
                                <label class="form-label">
                                    <?= htmlspecialchars($campo['nome']) ?>
                                    <?php if ($campo['obrigatorio']): ?>
                                    <span class="text-danger">*</span>
                                    <?php endif; ?>
                                </label>
                                
                                <?php
                                $valorAtual = $respostasMap[$campo['id']] ?? '';
                                $isRequired = $campo['obrigatorio'] ? 'required' : '';
                                
                                switch ($campo['tipo']):
                                    case 'textarea': ?>
                                    <textarea name="campos[<?= $campo['id'] ?>]" class="form-control" rows="3" <?= $isRequired ?>><?= htmlspecialchars($valorAtual) ?></textarea>
                                    <?php break;
                                    
                                    case 'select':
                                        $opcoes = explode(',', $campo['opcoes'] ?? '');
                                    ?>
                                    <select name="campos[<?= $campo['id'] ?>]" class="form-select" <?= $isRequired ?>>
                                        <option value="">Selecione</option>
                                        <?php foreach ($opcoes as $opcao): ?>
                                        <option value="<?= htmlspecialchars(trim($opcao)) ?>" <?= $valorAtual == trim($opcao) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars(trim($opcao)) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php break;
                                    
                                    case 'radio':
                                        $opcoes = explode(',', $campo['opcoes'] ?? '');
                                    ?>
                                    <div>
                                        <?php foreach ($opcoes as $idx => $opcao): ?>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="campos[<?= $campo['id'] ?>]" 
                                                   id="campo_<?= $campo['id'] ?>_<?= $idx ?>"
                                                   value="<?= htmlspecialchars(trim($opcao)) ?>" 
                                                   class="form-check-input"
                                                   <?= $valorAtual == trim($opcao) ? 'checked' : '' ?>
                                                   <?= $isRequired ?>>
                                            <label class="form-check-label" for="campo_<?= $campo['id'] ?>_<?= $idx ?>">
                                                <?= htmlspecialchars(trim($opcao)) ?>
                                            </label>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php break;
                                    
                                    case 'checkbox': ?>
                                    <div class="form-check">
                                        <input type="checkbox" name="campos[<?= $campo['id'] ?>]" 
                                               id="campo_<?= $campo['id'] ?>"
                                               value="Sim" class="form-check-input"
                                               <?= $valorAtual == 'Sim' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="campo_<?= $campo['id'] ?>">Sim</label>
                                    </div>
                                    <?php break;
                                    
                                    case 'date': ?>
                                    <input type="date" name="campos[<?= $campo['id'] ?>]" class="form-control" 
                                           value="<?= htmlspecialchars($valorAtual) ?>" <?= $isRequired ?>>
                                    <?php break;
                                    
                                    case 'number': ?>
                                    <input type="number" name="campos[<?= $campo['id'] ?>]" class="form-control" 
                                           value="<?= htmlspecialchars($valorAtual) ?>" <?= $isRequired ?>>
                                    <?php break;
                                    
                                    default: ?>
                                    <input type="text" name="campos[<?= $campo['id'] ?>]" class="form-control" 
                                           value="<?= htmlspecialchars($valorAtual) ?>" <?= $isRequired ?>>
                                <?php endswitch; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Parecer Final *</strong></label>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="radio" name="parecer" value="favoravel" id="parecerFavoravel" class="form-check-input" required>
                                    <label class="form-check-label text-success" for="parecerFavoravel">
                                        <i class="bi bi-check-circle"></i> Favorável
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="radio" name="parecer" value="nao_favoravel" id="parecerNaoFavoravel" class="form-check-input" required>
                                    <label class="form-check-label text-danger" for="parecerNaoFavoravel">
                                        <i class="bi bi-x-circle"></i> Não Favorável
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observações</label>
                        <textarea name="observacoes" class="form-control" rows="4" 
                                  placeholder="Digite observações adicionais se necessário"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100">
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
