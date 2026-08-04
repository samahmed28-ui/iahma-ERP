<?php
$s = $settings ?? [];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Application settings</h1>
        <p class="text-muted mb-0">Organisation, defaults and feature toggles</p>
    </div>
</div>

<form method="post" action="<?= e(base_url('settings')) ?>" enctype="multipart/form-data" class="js-once">
    <?= csrf_field() ?>
    <div class="panel mb-3">
        <div class="panel-header">Organisation</div>
        <div class="panel-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">App name</label>
                    <input type="text" name="app_name" class="form-control" value="<?= e((string) ($s['app_name'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Company name</label>
                    <input type="text" name="company_name" class="form-control" value="<?= e((string) ($s['company_name'] ?? '')) ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Company address</label>
                    <textarea name="company_address" class="form-control" rows="2"><?= e((string) ($s['company_address'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company phone</label>
                    <input type="text" name="company_phone" class="form-control" value="<?= e((string) ($s['company_phone'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company email</label>
                    <input type="email" name="company_email" class="form-control" value="<?= e((string) ($s['company_email'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">App logo</label>
                    <input type="file" name="app_logo" class="form-control" accept="image/*">
                    <?php if (!empty($s['app_logo'])): ?>
                    <div class="mt-2"><img src="<?= e(upload_url($s['app_logo'])) ?>" alt="Logo" style="max-height:48px"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="panel mb-3">
        <div class="panel-header">Defaults</div>
        <div class="panel-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date format</label>
                    <input type="text" name="date_format" class="form-control" value="<?= e((string) ($s['date_format'] ?? 'd-m-Y')) ?>" placeholder="d-m-Y">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Timezone</label>
                    <input type="text" name="timezone" class="form-control" value="<?= e((string) ($s['timezone'] ?? 'Asia/Kolkata')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">LCO code prefix</label>
                    <input type="text" name="lco_code_prefix" class="form-control" value="<?= e((string) ($s['lco_code_prefix'] ?? 'LCO')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Records per page</label>
                    <input type="number" min="5" max="200" name="records_per_page" class="form-control" value="<?= e((string) ($s['records_per_page'] ?? '25')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Upload max size (MB)</label>
                    <input type="number" min="1" max="50" name="upload_max_size_mb" class="form-control" value="<?= e((string) ($s['upload_max_size_mb'] ?? '5')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Document expiry alert (days)</label>
                    <input type="number" min="1" max="365" name="document_expiry_alert_days" class="form-control" value="<?= e((string) ($s['document_expiry_alert_days'] ?? '90')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Session timeout (minutes)</label>
                    <input type="number" min="5" max="1440" name="session_timeout_minutes" class="form-control" value="<?= e((string) ($s['session_timeout_minutes'] ?? '60')) ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="panel mb-3">
        <div class="panel-header">Feature toggles</div>
        <div class="panel-body">
            <div class="row g-3">
                <?php
                $labels = [
                    'enable_registration_fields' => 'Enable registration fields',
                    'enable_subscriber_fields' => 'Enable subscriber fields',
                    'enable_bank_fields' => 'Enable bank fields',
                    'viewer_can_export' => 'Allow viewer role to export',
                ];
                foreach ($labels as $key => $label):
                ?>
                <div class="col-md-6">
                    <label class="form-label"><?= e($label) ?></label>
                    <select name="<?= e($key) ?>" class="form-select">
                        <option value="1" <?= (string) ($s[$key] ?? '1') === '1' ? 'selected' : '' ?>>Enabled</option>
                        <option value="0" <?= (string) ($s[$key] ?? '1') === '0' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i>Save settings</button>
</form>
