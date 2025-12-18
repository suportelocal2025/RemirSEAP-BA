<?php $pageTitle = 'Dashboard'; require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-graph-up text-primary"></i> Dashboard</h2>
    <small class="text-muted">Visão geral do sistema</small>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Unidades Ativas</p>
                        <h2 class="mb-0 fw-bold"><?= $totalUnidades ?></h2>
                    </div>
                    <div class="dashboard-icon bg-primary-subtle">
                        <i class="bi bi-building text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Apenados em Remissão</p>
                        <h2 class="mb-0 fw-bold"><?= $totalApenados ?></h2>
                    </div>
                    <div class="dashboard-icon bg-info-subtle">
                        <i class="bi bi-people text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Com 30+ Dias Remidos</p>
                        <h2 class="mb-0 fw-bold"><?= $apenadosMaior30 ?></h2>
                        <a href="/superintendente/relatorios" class="small text-decoration-none">
                            Ver relatório <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="dashboard-icon bg-success-subtle">
                        <i class="bi bi-check-circle text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-bar-chart text-primary me-2"></i>Apenados por Unidade</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Unidade</th>
                        <th class="text-center" style="width: 150px;">Total</th>
                        <th>Proporção</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($estatisticasPorUnidade)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Nenhum dado disponível</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($estatisticasPorUnidade as $est): ?>
                    <tr>
                        <td class="fw-medium"><?= htmlspecialchars($est['nome']) ?></td>
                        <td class="text-center">
                            <span class="badge bg-secondary rounded-pill px-3"><?= $est['total'] ?></span>
                        </td>
                        <td>
                            <?php $pct = $totalApenados > 0 ? ($est['total'] / $totalApenados) * 100 : 0; ?>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: <?= $pct ?>%"></div>
                                </div>
                                <span class="ms-2 small text-muted" style="min-width: 45px;"><?= number_format($pct, 1) ?>%</span>
                            </div>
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
