<?php
/**
 * Sidebar navigation — role-filtered.
 *
 * Role 1 : Dashboard + Link Operations + Operators
 * Role 2 : Dashboard + PO + Invoices + Payments + Expenses
 * Role 3 : Dashboard + Reports + Charts
 */

$_sideRole = auth_role();
$_sidePage = basename($_SERVER['SCRIPT_NAME']);

/**
 * Helper: return 'active' if current page basename is in $pages list.
 *
 * @param string[] $pages
 */
$_active = static function (array $pages) use ($_sidePage): string {
    return in_array($_sidePage, $pages, true) ? 'active' : '';
};

/**
 * Helper: return 'show' for collapse sections that contain the active page.
 *
 * @param string[] $pages
 */
$_show = static function (array $pages) use ($_sidePage): string {
    return in_array($_sidePage, $pages, true) ? 'show' : '';
};
?>

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">

                <!-- ======================================================
                     CORE — visible to all roles
                     ====================================================== -->
                <div class="sb-sidenav-menu-heading">Core</div>

                <a class="nav-link <?= $_active(['index.php', 'dashboad1.php', 'index-recharge-legacy.php']) ?>" href="<?= url('index.php') ?>">
                    <div class="sb-nav-link-icon"><i class="bi bi-speedometer2"></i></div>
                    Dashboard
                </a>

                <!-- ======================================================
                     ROLE 1 — Link Operations & Operators
                     ====================================================== -->
                <?php if ($_sideRole === '1'): ?>

                <div class="sb-sidenav-menu-heading">Link Operations</div>

                <!-- Link Status -->
                <a class="nav-link <?= $_active(['linkstatus.php','addlink.php','linkpinfo.php','terminated.php','allrecord.php']) ?> collapsed"
                   href="#collapseLinks"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['linkstatus.php','addlink.php','linkpinfo.php','terminated.php','allrecord.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapseLinks">
                    <div class="sb-nav-link-icon"><i class="bi bi-link-45deg"></i></div>
                    Link Status
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['linkstatus.php','addlink.php','linkpinfo.php','terminated.php','allrecord.php']) ?>" id="collapseLinks" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['addlink.php']) ?>"    href="<?= url('addlink.php') ?>">Add Record</a>
                        <a class="nav-link <?= $_active(['linkpinfo.php']) ?>"  href="<?= url('linkpinfo.php') ?>">Pending Info</a>
                        <a class="nav-link <?= $_active(['terminated.php']) ?>" href="<?= url('terminated.php') ?>">Terminated</a>
                        <a class="nav-link <?= $_active(['linkstatus.php']) ?>" href="<?= url('linkstatus.php') ?>">All Records</a>
                        <a class="nav-link <?= $_active(['allrecord.php']) ?>"  href="<?= url('allrecord.php') ?>">All Links</a>
                    </nav>
                </div>

                <!-- Shifting -->
                <a class="nav-link <?= $_active(['shifting.php']) ?>" href="<?= url('shifting.php') ?>">
                    <div class="sb-nav-link-icon"><i class="bi bi-arrows-move"></i></div>
                    Shifting
                </a>

                <!-- Operators -->
                <a class="nav-link <?= $_active(['alloperator.php','operatorstatus.php','updateoperator.php']) ?> collapsed"
                   href="#collapseOperators"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['alloperator.php','operatorstatus.php','updateoperator.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapseOperators">
                    <div class="sb-nav-link-icon"><i class="bi bi-building"></i></div>
                    Operators
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['alloperator.php','operatorstatus.php','updateoperator.php']) ?>" id="collapseOperators" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['operatorstatus.php']) ?>" href="<?= url('operatorstatus.php') ?>">Pending Info</a>
                        <a class="nav-link <?= $_active(['alloperator.php']) ?>"    href="<?= url('alloperator.php') ?>">All Operators</a>
                    </nav>
                </div>

                <?php endif; // role 1 ?>


                <!-- ======================================================
                     ROLE 2 — Finance (PO / Invoices / Payments / Expenses)
                     ====================================================== -->
                <?php if ($_sideRole === '2'): ?>

                <div class="sb-sidenav-menu-heading">Finance</div>

                <!-- PO -->
                <a class="nav-link <?= $_active(['postatus.php','viewallpo.php','renewalstatus.php','renewpo.php','addpo.php','porenewcheck.php']) ?> collapsed"
                   href="#collapsePO"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['postatus.php','viewallpo.php','renewalstatus.php','renewpo.php','addpo.php','porenewcheck.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapsePO">
                    <div class="sb-nav-link-icon"><i class="bi bi-file-earmark-text"></i></div>
                    Purchase Orders
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['postatus.php','viewallpo.php','renewalstatus.php','renewpo.php','addpo.php','porenewcheck.php']) ?>" id="collapsePO" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['addpo.php']) ?>"          href="<?= url('addpo.php') ?>">Add PO</a>
                        <a class="nav-link <?= $_active(['postatus.php']) ?>"        href="<?= url('postatus.php') ?>">Pending POs</a>
                        <a class="nav-link <?= $_active(['renewalstatus.php']) ?>"   href="<?= url('renewalstatus.php') ?>">PO Renewal</a>
                        <a class="nav-link <?= $_active(['viewallpo.php']) ?>"       href="<?= url('viewallpo.php') ?>">All POs</a>
                    </nav>
                </div>

                <!-- Invoices -->
                <a class="nav-link <?= $_active(['invoicestatus.php','viewallinvoice.php','viewallinvoice1.php','reinvoice.php','addinvoice.php','addinvoice1.php','addinvoice2.php','reinvoicecheck.php','reinvoicecopy.php']) ?> collapsed"
                   href="#collapseInvoices"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['invoicestatus.php','viewallinvoice.php','viewallinvoice1.php','reinvoice.php','addinvoice.php','addinvoice1.php','addinvoice2.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapseInvoices">
                    <div class="sb-nav-link-icon"><i class="bi bi-receipt"></i></div>
                    Invoices
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['invoicestatus.php','viewallinvoice.php','viewallinvoice1.php','reinvoice.php','addinvoice.php','addinvoice1.php','addinvoice2.php']) ?>" id="collapseInvoices" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['invoicestatus.php']) ?>"   href="<?= url('invoicestatus.php') ?>">Pending</a>
                        <a class="nav-link <?= $_active(['reinvoice.php']) ?>"       href="<?= url('reinvoice.php') ?>">Re-Invoice</a>
                        <a class="nav-link <?= $_active(['viewallinvoice.php']) ?>"  href="<?= url('viewallinvoice.php') ?>">All Invoices</a>
                        <a class="nav-link <?= $_active(['viewallinvoice1.php']) ?>" href="<?= url('viewallinvoice1.php') ?>">Invoice List 2</a>
                    </nav>
                </div>

                <!-- Payments -->
                <a class="nav-link <?= $_active(['paymentstatus.php','paymentstatus1.php','viewallpayment.php','receivepayment.php','addpayment.php']) ?> collapsed"
                   href="#collapsePayments"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['paymentstatus.php','paymentstatus1.php','viewallpayment.php','receivepayment.php','addpayment.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapsePayments">
                    <div class="sb-nav-link-icon"><i class="bi bi-cash-stack"></i></div>
                    Payments
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['paymentstatus.php','paymentstatus1.php','viewallpayment.php','receivepayment.php','addpayment.php']) ?>" id="collapsePayments" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['paymentstatus.php','addpayment.php']) ?>" href="<?= url('paymentstatus.php') ?>">Pending Payment</a>
                        <a class="nav-link <?= $_active(['paymentstatus1.php']) ?>"                 href="<?= url('paymentstatus1.php') ?>">Pending Payment 2</a>
                        <a class="nav-link <?= $_active(['viewallpayment.php']) ?>"                 href="<?= url('viewallpayment.php') ?>">All Payments</a>
                    </nav>
                </div>

                <!-- Expenses -->
                <a class="nav-link <?= $_active(['addexpense.php','addexpensestatus.php','viewallexpense.php']) ?> collapsed"
                   href="#collapseExpenses"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['addexpense.php','addexpensestatus.php','viewallexpense.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapseExpenses">
                    <div class="sb-nav-link-icon"><i class="bi bi-wallet2"></i></div>
                    Expenses
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['addexpense.php','addexpensestatus.php','viewallexpense.php']) ?>" id="collapseExpenses" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['addexpensestatus.php']) ?>" href="<?= url('addexpensestatus.php') ?>">Add Expense</a>
                        <a class="nav-link <?= $_active(['viewallexpense.php']) ?>"   href="<?= url('viewallexpense.php') ?>">All Expenses</a>
                    </nav>
                </div>

                <a class="nav-link <?= $_active(['ageing.php']) ?>" href="<?= url('ageing.php') ?>">
                    <div class="sb-nav-link-icon"><i class="bi bi-hourglass-split"></i></div>
                    Receivables Ageing
                </a>

                <?php endif; // role 2 ?>


                <!-- ======================================================
                     ROLE 3 — Reports & Charts
                     ====================================================== -->
                <?php if ($_sideRole === '3'): ?>

                <div class="sb-sidenav-menu-heading">Analytics</div>

                <!-- Reports -->
                <a class="nav-link <?= $_active(['monthwise.php','finicialyear.php','allreport.php','allreport1.php','viewinvoicemonthwise.php','ageing.php']) ?> collapsed"
                   href="#collapseReports"
                   data-bs-toggle="collapse"
                   aria-expanded="<?= $_show(['monthwise.php','finicialyear.php','allreport.php','allreport1.php','viewinvoicemonthwise.php']) === 'show' ? 'true' : 'false' ?>"
                   aria-controls="collapseReports">
                    <div class="sb-nav-link-icon"><i class="bi bi-bar-chart-line"></i></div>
                    Reports
                    <div class="sb-sidenav-collapse-arrow"><i class="bi bi-chevron-down"></i></div>
                </a>
                <div class="collapse <?= $_show(['monthwise.php','finicialyear.php','allreport.php','allreport1.php','viewinvoicemonthwise.php','ageing.php']) ?>" id="collapseReports" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $_active(['monthwise.php']) ?>"           href="<?= url('monthwise.php') ?>">Month Wise</a>
                        <a class="nav-link <?= $_active(['finicialyear.php']) ?>"         href="<?= url('finicialyear.php') ?>">Financial Year</a>
                        <a class="nav-link <?= $_active(['viewinvoicemonthwise.php']) ?>" href="<?= url('viewinvoicemonthwise.php') ?>">Invoice Month Wise</a>
                        <a class="nav-link <?= $_active(['ageing.php']) ?>"              href="<?= url('ageing.php') ?>">Receivables Ageing</a>
                        <a class="nav-link <?= $_active(['allreport.php']) ?>"            href="<?= url('allreport.php') ?>">All Reports</a>
                        <a class="nav-link <?= $_active(['allreport1.php']) ?>"           href="<?= url('allreport1.php') ?>">All Reports 2</a>
                    </nav>
                </div>

                <!-- Charts -->
                <a class="nav-link <?= $_active(['chart.php']) ?>" href="<?= url('chart.php') ?>">
                    <div class="sb-nav-link-icon"><i class="bi bi-pie-chart"></i></div>
                    Charts
                </a>

                <?php endif; // role 3 ?>


                <!-- ======================================================
                     Shared — Profile (all roles)
                     ====================================================== -->
                <div class="sb-sidenav-menu-heading">Account</div>
                <a class="nav-link <?= $_active(['profile.php']) ?>" href="<?= url('profile.php') ?>">
                    <div class="sb-nav-link-icon"><i class="bi bi-person-circle"></i></div>
                    Profile
                </a>
                <a class="nav-link <?= $_active(['notifications.php']) ?>" href="<?= url('notifications.php') ?>">
                    <div class="sb-nav-link-icon"><i class="bi bi-bell"></i></div>
                    Notifications
                </a>

            </div>
        </div><!-- /.sb-sidenav-menu -->

        <!-- Sidebar footer -->
        <div class="sb-sidenav-footer">
            <?php if (auth_check()): $_su = auth_user(); ?>
            <div class="small">Logged in as</div>
            <div class="user-name"><?= e($_su['user_name'] ?? '') ?></div>
            <?php endif; ?>
        </div>

    </nav>
</div><!-- /#layoutSidenav_nav -->
