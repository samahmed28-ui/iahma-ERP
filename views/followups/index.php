<?php $rows = $rows ?? []; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Follow-ups</h1>
        <p class="text-muted mb-0">Pending, in-progress and overdue actions</p>
    </div>
</div>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <?php if (!$rows): ?>
            <div class="empty-state">No pending or overdue follow-ups.</div>
        <?php else: ?>
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Due date</th>
                    <th>Subject</th>
                    <th>LCO</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Assigned to</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $f): ?>
                <?php
                $status = (string) ($f['status'] ?? 'pending');
                $rowClass = $status === 'overdue' ? 'table-danger' : '';
                ?>
                <tr class="<?= e($rowClass) ?>">
                    <td class="text-nowrap"><?= e(format_date($f['next_action_date'] ?? null)) ?></td>
                    <td class="fw-semibold"><?= e($f['subject'] ?? '') ?></td>
                    <td>
                        <a href="<?= e(base_url('lcos/view/' . $f['lco_id'])) ?>#followups">
                            <?= e($f['lco_code'] ?? '') ?> · <?= e($f['company_name'] ?? '') ?>
                        </a>
                    </td>
                    <td>
                        <span class="badge text-bg-<?= e($status === 'overdue' ? 'danger' : ($status === 'in_progress' ? 'info' : 'warning')) ?>">
                            <?= e(ucfirst(str_replace('_', ' ', $status))) ?>
                        </span>
                    </td>
                    <td><?= e(ucfirst((string) ($f['priority'] ?? 'normal'))) ?></td>
                    <td><?= e($f['assigned_name'] ?? '') ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('lcos/view/' . $f['lco_id'])) ?>#followups"><i class="fa-solid fa-eye"></i></a>
                        <form method="post" action="<?= e(base_url('followups/complete/' . $f['id'])) ?>" class="d-inline js-once">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-success" type="submit">Complete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
