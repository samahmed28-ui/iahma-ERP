(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    window.LCO = {
        csrf,
        baseUrl: document.querySelector('meta[name="base-url"]')?.content || '',
        showLoading() {
            document.getElementById('loadingOverlay')?.classList.add('show');
        },
        hideLoading() {
            document.getElementById('loadingOverlay')?.classList.remove('show');
        },
        toast(message, type = 'success') {
            const el = document.getElementById('appToast');
            if (!el) return alert(message);
            el.className = 'toast align-items-center text-bg-' + type + ' border-0';
            el.querySelector('.toast-body').textContent = message;
            bootstrap.Toast.getOrCreateInstance(el).show();
        },
        async fetchJson(url, options = {}) {
            this.showLoading();
            try {
                const res = await fetch(url, options);
                return await res.json();
            } finally {
                this.hideLoading();
            }
        }
    };

    // Sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('appSidebar')?.classList.toggle('show');
        document.getElementById('sidebarBackdrop')?.classList.toggle('show');
    });
    document.getElementById('sidebarBackdrop')?.addEventListener('click', () => {
        document.getElementById('appSidebar')?.classList.remove('show');
        document.getElementById('sidebarBackdrop')?.classList.remove('show');
    });

    // Prevent double submit
    document.querySelectorAll('form.js-once').forEach((form) => {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.dataset.originalText = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
            }
        });
    });

    // Cascading location selects
    async function loadOptions(url, select, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
        const data = await LCO.fetchJson(url);
        (data.data || []).forEach((row) => {
            const opt = document.createElement('option');
            opt.value = row.id;
            opt.textContent = row.name;
            select.appendChild(opt);
        });
    }

    document.querySelectorAll('[data-state-select]').forEach((stateSelect) => {
        const districtSelect = document.querySelector(stateSelect.dataset.districtTarget);
        const citySelect = document.querySelector(stateSelect.dataset.cityTarget);
        stateSelect.addEventListener('change', async () => {
            if (!districtSelect) return;
            const id = stateSelect.value;
            if (!id) {
                districtSelect.innerHTML = '<option value="">Select district</option>';
                if (citySelect) citySelect.innerHTML = '<option value="">Select city</option>';
                return;
            }
            await loadOptions(`${LCO.baseUrl}/api/districts?state_id=${id}`, districtSelect, 'Select district');
            if (citySelect) citySelect.innerHTML = '<option value="">Select city</option>';
        });
        if (districtSelect) {
            districtSelect.addEventListener('change', async () => {
                if (!citySelect) return;
                const id = districtSelect.value;
                if (!id) {
                    citySelect.innerHTML = '<option value="">Select city</option>';
                    return;
                }
                await loadOptions(`${LCO.baseUrl}/api/cities?district_id=${id}`, citySelect, 'Select city');
            });
        }
    });

    // Confirm modals via data attribute
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // Init DataTables if present
    if (window.jQuery && $.fn.DataTable) {
        $('.datatable').DataTable({
            pageLength: 25,
            order: [],
            responsive: true
        });
    }
})();
