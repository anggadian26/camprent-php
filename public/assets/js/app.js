document.addEventListener('DOMContentLoaded', function () {
    // Toggle sidebar di mobile
    const toggleBtn = document.getElementById('sidebarToggle');
    const wrapper = document.getElementById('wrapper');
    if (toggleBtn && wrapper) {
        toggleBtn.addEventListener('click', function () {
            wrapper.classList.toggle('toggled');
        });
    }

    // Dynamic item rows & live calculation di form transaksi
    const container = document.getElementById('rentalItemsContainer');
    const addBtn = document.getElementById('addItemRow');
    const borrowInput = document.getElementById('borrow_date');
    const dueInput = document.getElementById('due_date');
    const totalEl = document.getElementById('estimatedTotal');
    const daysEl = document.getElementById('totalDaysLabel');

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function recalculateTotal() {
        if (!container || !totalEl) return;

        let days = 1;
        if (borrowInput && dueInput && borrowInput.value && dueInput.value) {
            const d1 = new Date(borrowInput.value);
            const d2 = new Date(dueInput.value);
            const diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
            days = diff > 0 ? diff : 1;
        }
        if (daysEl) daysEl.textContent = days;

        let total = 0;
        container.querySelectorAll('.rental-item-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.qty-input');
            const selectedOpt = select.options[select.selectedIndex];
            const price = parseFloat(selectedOpt?.dataset?.price || 0);
            const qty = parseInt(qtyInput.value || 0, 10);
            total += price * qty * days;
        });

        totalEl.textContent = formatRupiah(total);
    }

    if (container && addBtn) {
        addBtn.addEventListener('click', function () {
            const firstRow = container.querySelector('.rental-item-row');
            const newRow = firstRow.cloneNode(true);
            newRow.querySelector('.product-select').value = '';
            newRow.querySelector('.qty-input').value = 1;
            const removeBtn = newRow.querySelector('.remove-row');
            removeBtn.disabled = false;
            container.appendChild(newRow);
            recalculateTotal();
        });

        container.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-row');
            if (btn && container.querySelectorAll('.rental-item-row').length > 1) {
                btn.closest('.rental-item-row').remove();
                recalculateTotal();
            }
        });

        container.addEventListener('change', recalculateTotal);
        container.addEventListener('input', recalculateTotal);
        if (borrowInput) borrowInput.addEventListener('change', recalculateTotal);
        if (dueInput) dueInput.addEventListener('change', recalculateTotal);

        recalculateTotal();
    }
});
