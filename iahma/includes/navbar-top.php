<?php
/**
 * Top navigation bar.
 */
$_navUser = auth_user();
$_navName = $_navUser ? e($_navUser['user_name']) : '';
?>
<nav class="sb-topnav navbar navbar-expand navbar-dark">

    <!-- Brand -->
    <a class="navbar-brand ps-3" href="<?= url('index.php') ?>">
        <i class="bi bi-reception-4 me-2"></i>IAHMA TECHNOLOGY
    </a>

    <!-- Sidebar toggle -->
    <button
        class="btn btn-link btn-sm order-1 order-lg-0 ms-3"
        id="sidebarToggle"
        type="button"
        aria-label="Toggle sidebar"
    >
        <i class="bi bi-list fs-5"></i>
    </button>

    <!-- Search -->
    <form
        class="d-none d-md-flex topnav-search ms-auto me-3 align-items-center"
        action="<?= url('search.php') ?>"
        method="GET"
        role="search"
    >
        <div class="input-group input-group-sm">
            <input
                type="search"
                name="q"
                class="form-control"
                placeholder="Search records&hellip;"
                aria-label="Search"
                value="<?= e((string) ($_GET['q'] ?? '')) ?>"
                style="min-width:200px"
            >
            <button class="btn btn-search" type="submit" aria-label="Submit search">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </form>

    <!-- Right-hand controls -->
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 flex-row align-items-center gap-1">

        <?php if ($_navUser): ?>

        <!-- Notifications placeholder -->
        <li class="nav-item d-none d-sm-block">
            <a class="nav-link px-2" href="#" title="Notifications" aria-label="Notifications">
                <i class="bi bi-bell"></i>
            </a>
        </li>

        <!-- User dropdown -->
        <li class="nav-item dropdown">
            <a
                class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                id="navUserDropdown"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <span
                    class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width:30px;height:30px;background:rgba(255,255,255,0.15);font-size:0.8rem;font-weight:700"
                >
                    <?= strtoupper(substr((string)($_navUser['user_name'] ?? 'U'), 0, 1)) ?>
                </span>
                <span class="d-none d-lg-inline" style="font-size:0.83rem">
                    <?= $_navName ?>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navUserDropdown">
                <li>
                    <span class="dropdown-item-text text-muted small">
                        <?= e((string) ($_navUser['user_email'] ?? '')) ?>
                    </span>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-person me-2"></i>Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-clock-history me-2"></i>Activity Log
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item text-danger" href="<?= url('logout.php') ?>">
                        <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                    </a>
                </li>
            </ul>
        </li>

        <?php endif; ?>
    </ul>

</nav>
