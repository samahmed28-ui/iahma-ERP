<?php
$s = $stats;
$pageScripts = "
const chartOpts = {responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}}};
function mkChart(id, type, rows, labelKey='label', valueKey='value') {
  const el = document.getElementById(id);
  if (!el) return;
  new Chart(el, {
    type,
    data: {
      labels: rows.map(r => r[labelKey]),
      datasets: [{
        label: 'LCOs',
        data: rows.map(r => Number(r[valueKey]||0)),
        backgroundColor: ['#0b4f7a','#1a7bb5','#486581','#627d98','#9fb3c8','#d9e2ec','#0c6b58','#b44d12','#9b2c2c','#553c9a']
      }]
    },
    options: chartOpts
  });
}
mkChart('chartState','bar'," . json_encode($charts['by_state']) . ");
mkChart('chartDistrict','bar'," . json_encode($charts['by_district']) . ");
mkChart('chartCity','bar'," . json_encode($charts['by_city']) . ");
mkChart('chartActive','doughnut'," . json_encode($charts['active_inactive']) . ");
mkChart('chartService','pie'," . json_encode($charts['by_service']) . ");
mkChart('chartMonthly','line'," . json_encode($charts['monthly']) . ");
";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted mb-0">Live figures from the LCO database</p>
    </div>
    <?php if (can('lco.create')): ?>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('lcos/quick-add')) ?>" class="btn btn-primary"><i class="fa-solid fa-phone-volume me-1"></i>Quick Add</a>
        <a href="<?= e(base_url('lcos?profile_stage=basic')) ?>" class="btn btn-outline-secondary">Basic pending</a>
    </div>
    <?php endif; ?>
</div>

<div class="row g-3 mb-3">
    <?php
    $cards = [
        ['Total LCOs', $s['total'], 'fa-building', 'lcos'],
        ['Active', $s['active'], 'fa-circle-check', 'lcos?status_slug=active'],
        ['Inactive', $s['inactive'], 'fa-circle-pause', 'lcos'],
        ['Suspended', $s['suspended'], 'fa-ban', 'lcos'],
        ['Pending verification', $s['pending_verification'], 'fa-hourglass-half', 'lcos?verification_status=pending'],
        ['Cities covered', $s['cities'], 'fa-city', 'reports/by_city'],
        ['Districts covered', $s['districts'], 'fa-map', 'reports/by_district'],
        ['Service areas', $s['service_areas'], 'fa-location-dot', 'masters'],
        ['Added this month', $s['added_this_month'], 'fa-calendar-plus', 'reports/newly_added'],
        ['Expiring documents', $s['expiring_documents'], 'fa-file-circle-exclamation', 'reports/reg_expiry'],
        ['Missing documents', $s['missing_documents'], 'fa-file-circle-xmark', 'reports/missing_docs'],
    ];
    foreach ($cards as [$label, $value, $icon, $link]): ?>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="<?= e(base_url($link)) ?>" class="text-decoration-none text-dark">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="label"><?= e($label) ?></div>
                        <div class="value"><?= e((string)$value) ?></div>
                    </div>
                    <div class="icon"><i class="fa-solid <?= e($icon) ?>"></i></div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6"><div class="panel"><div class="panel-header">LCOs by state</div><div class="panel-body" style="height:280px"><canvas id="chartState"></canvas></div></div></div>
    <div class="col-lg-6"><div class="panel"><div class="panel-header">LCOs by district</div><div class="panel-body" style="height:280px"><canvas id="chartDistrict"></canvas></div></div></div>
    <div class="col-lg-6"><div class="panel"><div class="panel-header">LCOs by city</div><div class="panel-body" style="height:280px"><canvas id="chartCity"></canvas></div></div></div>
    <div class="col-lg-6"><div class="panel"><div class="panel-header">Active vs inactive</div><div class="panel-body" style="height:280px"><canvas id="chartActive"></canvas></div></div></div>
    <div class="col-lg-6"><div class="panel"><div class="panel-header">LCOs by service type</div><div class="panel-body" style="height:280px"><canvas id="chartService"></canvas></div></div></div>
    <div class="col-lg-6"><div class="panel"><div class="panel-header">Monthly registration trend</div><div class="panel-body" style="height:280px"><canvas id="chartMonthly"></canvas></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">Recent LCO records</div>
            <div class="panel-body p-0">
                <?php if (!$recent): ?><div class="empty-state">No LCO records yet.</div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recent as $r): ?>
                    <a class="list-group-item list-group-item-action" href="<?= e(base_url('lcos/view/' . $r['id'])) ?>">
                        <div class="fw-semibold"><?= e($r['company_name']) ?></div>
                        <small class="text-muted"><?= e($r['lco_code']) ?> · <?= e(format_datetime($r['created_at'])) ?></small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">Recently updated</div>
            <div class="panel-body p-0">
                <?php if (!$updated): ?><div class="empty-state">No updates yet.</div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($updated as $r): ?>
                    <a class="list-group-item list-group-item-action" href="<?= e(base_url('lcos/view/' . $r['id'])) ?>">
                        <div class="fw-semibold"><?= e($r['company_name']) ?></div>
                        <small class="text-muted"><?= e(format_datetime($r['updated_at'])) ?></small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">Upcoming follow-ups</div>
            <div class="panel-body p-0">
                <?php if (!$followups): ?><div class="empty-state">No pending follow-ups.</div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($followups as $f): ?>
                    <a class="list-group-item list-group-item-action" href="<?= e(base_url('lcos/view/' . $f['lco_id'])) ?>#followups">
                        <div class="fw-semibold"><?= e($f['subject']) ?></div>
                        <small class="text-muted"><?= e($f['company_name']) ?> · due <?= e(format_date($f['next_action_date'])) ?> · <?= e($f['status']) ?></small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($expiring): ?>
<div class="panel mt-3">
    <div class="panel-header">Documents expiring within 90 days</div>
    <div class="panel-body table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>LCO</th><th>Document</th><th>Category</th><th>Expiry</th><th>Days left</th></tr></thead>
            <tbody>
            <?php foreach ($expiring as $d): ?>
                <tr>
                    <td><a href="<?= e(base_url('lcos/view/' . $d['lco_id'])) ?>"><?= e($d['lco_code']) ?></a></td>
                    <td><?= e($d['document_name']) ?></td>
                    <td><?= e($d['category_name']) ?></td>
                    <td><?= e(format_date($d['expiry_date'])) ?></td>
                    <td><span class="badge bg-<?= ((int)$d['days_left'] <= 7 ? 'danger' : ((int)$d['days_left'] <= 30 ? 'warning' : 'secondary')) ?>"><?= e((string)$d['days_left']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
