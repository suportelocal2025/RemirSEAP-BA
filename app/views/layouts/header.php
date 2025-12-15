<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'SiSRemir-BA' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php $user = getCurrentUser(); ?>
<?php if ($user): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">
            <i class="bi bi-building"></i> SiSRemir-BA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if ($user['perfil'] === 'administrativo'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/unidades"><i class="bi bi-building"></i> Unidades</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/usuarios"><i class="bi bi-people"></i> Usuários</a>
                </li>
                <?php endif; ?>
                
                <?php if ($user['perfil'] === 'gestor' || $user['perfil'] === 'administrativo'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/gestor/apenados"><i class="bi bi-person-badge"></i> Apenados</a>
                </li>
                <?php endif; ?>
                
                <?php if ($user['perfil'] === 'superintendente' || $user['perfil'] === 'administrativo'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/superintendente"><i class="bi bi-graph-up"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/superintendente/relatorios"><i class="bi bi-file-earmark-pdf"></i> Relatórios</a>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($user['nome']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted"><?= ucfirst($user['perfil']) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<div class="container-fluid py-4">
    <?php if ($success = flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if ($error = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
