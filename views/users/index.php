<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Users</h1>
        <p class="text-muted mb-0">Manage application accounts and roles</p>
    </div>
    <a href="<?= e(base_url('users/create')) ?>" class="btn btn-primary"><i class="fa-solid fa-user-plus me-1"></i>Add user</a>
</div>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <?php if (empty($users)): ?>
            <div class="empty-state">No users found.</div>
        <?php else: ?>
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last login</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td class="fw-semibold"><?= e($u['full_name']) ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['mobile'] ?? '') ?></td>
                    <td><?= e($u['role_name'] ?? '') ?></td>
                    <td>
                        <?php if (!empty($u['is_active'])): ?>
                        <span class="badge text-bg-success">Active</span>
                        <?php else: ?>
                        <span class="badge text-bg-secondary">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td><small><?= e(format_datetime($u['last_login_at'] ?? null)) ?></small></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('users/edit/' . $u['id'])) ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (!empty($u['is_active']) && ($u['role_slug'] ?? '') !== 'super_admin'): ?>
                        <form method="post" action="<?= e(base_url('users/deactivate/' . $u['id'])) ?>" class="d-inline js-once" onsubmit="return confirm('Deactivate this user?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-user-slash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
