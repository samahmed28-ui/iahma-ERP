<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Reports</h1>
        <p class="text-muted mb-0">Operational and directory reports for LCO data</p>
    </div>
</div>

<div class="row g-3">
    <?php foreach ($reports as $type => $label): ?>
    <div class="col-md-6 col-xl-4">
        <a href="<?= e(base_url('reports/' . $type)) ?>" class="text-decoration-none text-dark">
            <div class="panel h-100 mb-0">
                <div class="panel-body d-flex align-items-start gap-3">
                    <div class="stat-card icon flex-shrink-0" style="width:auto;padding:.75rem"><i class="fa-solid fa-chart-column"></i></div>
                    <div>
                        <div class="fw-semibold"><?= e($label) ?></div>
                        <small class="text-muted">Open report · filter · export</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
