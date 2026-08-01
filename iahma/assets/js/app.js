/**
 * IAHMA App JS
 * Sidebar toggle, confirm dialogs, double-submit guard, toast dismiss.
 */
(function () {
    'use strict';

    /* ------------------------------------------------------------------
       Sidebar toggle
       ------------------------------------------------------------------ */
    var toggleBtn = document.getElementById('sidebarToggle');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            try {
                localStorage.setItem(
                    'iahma_sidebar_toggled',
                    document.body.classList.contains('sb-sidenav-toggled') ? '1' : '0'
                );
            } catch (_) {}
        });

        // Restore last state
        try {
            if (localStorage.getItem('iahma_sidebar_toggled') === '1') {
                document.body.classList.add('sb-sidenav-toggled');
            }
        } catch (_) {}
    }

    /* ------------------------------------------------------------------
       Confirm dialogs — add data-confirm="Are you sure?" to any link/button
       ------------------------------------------------------------------ */
    document.addEventListener('click', function (e) {
        var el = e.target.closest('[data-confirm]');
        if (!el) return;
        var msg = el.getAttribute('data-confirm') || 'Are you sure?';
        if (!window.confirm(msg)) {
            e.preventDefault();
            e.stopPropagation();
        }
    });

    /* ------------------------------------------------------------------
       Double-submit guard for forms with class .csrf-aware or any form
       that submits via POST (exclude data-allow-resubmit forms).
       ------------------------------------------------------------------ */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form.getAttribute('data-allow-resubmit') === 'true') return;
        if (form._iahma_submitted) {
            e.preventDefault();
            return;
        }
        form._iahma_submitted = true;

        // Visually disable submit buttons
        var buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        buttons.forEach(function (btn) {
            btn.disabled = true;
            if (btn.tagName === 'BUTTON') {
                btn.setAttribute('data-original-text', btn.innerHTML);
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Processing&hellip;';
            }
        });

        // Re-enable after 10 s as a safety net (network error, etc.)
        setTimeout(function () {
            form._iahma_submitted = false;
            buttons.forEach(function (btn) {
                btn.disabled = false;
                var orig = btn.getAttribute('data-original-text');
                if (orig) btn.innerHTML = orig;
            });
        }, 10000);
    });

    /* ------------------------------------------------------------------
       Auto-dismiss Bootstrap 5 toasts/alerts after 5 seconds
       ------------------------------------------------------------------ */
    document.addEventListener('DOMContentLoaded', function () {
        var alerts = document.querySelectorAll('.alert.alert-dismissible.fade.show');
        alerts.forEach(function (alert) {
            setTimeout(function () {
                var bsAlert = window.bootstrap && bootstrap.Alert.getOrCreateInstance
                    ? bootstrap.Alert.getOrCreateInstance(alert)
                    : null;
                if (bsAlert) {
                    bsAlert.close();
                } else {
                    alert.style.opacity = '0';
                    setTimeout(function () { alert.remove(); }, 400);
                }
            }, 5000);
        });
    });

})();
