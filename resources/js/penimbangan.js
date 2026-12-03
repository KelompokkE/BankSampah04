import '../css/penimbangan.css';

document.addEventListener('DOMContentLoaded', () => {
    const config = window.penimbanganConfig || {};

    const modal = document.getElementById('timbangModal');
    const form = document.getElementById('timbangForm');
    const methodInput = document.getElementById('timbangMethod');
    const dateInput = document.getElementById('timbangTanggal');
    const typeSelect = document.getElementById('timbangJenis');
    const weightInput = document.getElementById('timbangBerat');
    const pricePreview = document.getElementById('timbangPricePreview');
    const totalPreview = document.getElementById('timbangTotalPreview');
    const modalTitle = document.getElementById('timbangModalTitle');
    const modalDescription = document.getElementById('timbangModalDescription');
    const saveButton = document.getElementById('timbangSaveBtn');
    const formError = document.getElementById('timbangFormError');
    const searchInput = document.getElementById('searchTimbang');
    const tableBody = document.getElementById('timbangTableBody');
    const visibleCount = document.getElementById('visibleTimbang');

    if (!modal || !form || !typeSelect || !weightInput) return;

    let originalTypeId = null;
    let originalPrice = 0;
    let isEditing = false;
    let noResultRow = null;

    const formatRupiah = (value) => {
        const number = Number(value) || 0;

        return 'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(number);
    };

    const getToday = () => {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    };

    const getSelectedPrice = () => {
        const selected = typeSelect.options[typeSelect.selectedIndex];

        if (!selected || !selected.value) return 0;

        // Jika jenis tidak berubah saat mengedit, pertahankan harga historis.
        if (isEditing && String(selected.value) === String(originalTypeId)) {
            return originalPrice;
        }

        return Number(selected.dataset.price || 0);
    };

    const updateCalculation = () => {
        const price = getSelectedPrice();
        const weight = Number(weightInput.value || 0);
        const total = price * weight;

        pricePreview.textContent = formatRupiah(price);
        totalPreview.textContent = formatRupiah(total);
    };

    const showError = (message) => {
        if (!formError) return;

        formError.textContent = message;
        formError.classList.add('is-visible');
    };

    const clearError = () => {
        if (!formError) return;

        formError.textContent = '';
        formError.classList.remove('is-visible');
    };

    const restoreInactiveOptions = () => {
        Array.from(typeSelect.options).forEach((option) => {
            if (!option.value) return;

            option.disabled = option.dataset.active !== '1';
        });
    };

    const openModal = () => {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        window.setTimeout(() => {
            dateInput.focus({ preventScroll: true });
        }, 120);
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        isEditing = false;
        originalTypeId = null;
        originalPrice = 0;

        restoreInactiveOptions();
        clearError();
        saveButton.disabled = false;
        saveButton.textContent = 'Simpan Penimbangan';
    };

    const openAddModal = () => {
        form.reset();
        form.action = config.storeUrl;
        methodInput.value = 'POST';

        isEditing = false;
        originalTypeId = null;
        originalPrice = 0;

        restoreInactiveOptions();

        dateInput.value = getToday();
        typeSelect.value = '';
        weightInput.value = '';

        modalTitle.textContent = 'Tambah Penimbangan';
        modalDescription.textContent =
            'Lengkapi informasi hasil penimbangan sampah.';

        saveButton.textContent = 'Simpan Penimbangan';
        saveButton.disabled = false;

        clearError();
        updateCalculation();
        openModal();
    };

    const openEditModal = (button) => {
        const id = button.dataset.id;
        const date = button.dataset.date;
        const typeId = button.dataset.type;
        const weight = button.dataset.weight;
        const price = button.dataset.price;

        if (!id || !typeId) {
            showError('Data penimbangan tidak lengkap. Silakan muat ulang halaman.');
            return;
        }

        form.reset();
        restoreInactiveOptions();

        isEditing = true;
        originalTypeId = String(typeId);
        originalPrice = Number(price || 0);

        const currentOption = Array.from(typeSelect.options)
            .find((option) => String(option.value) === String(typeId));

        // Jenis yang sudah nonaktif tetap boleh dipertahankan
        // pada transaksi lama selama jenisnya tidak diganti.
        if (currentOption) {
            currentOption.disabled = false;
            typeSelect.value = String(typeId);
        }

        form.action = config.updateUrlTemplate.replace('__ID__', id);
        methodInput.value = 'PUT';

        dateInput.value = date;
        weightInput.value = weight;

        modalTitle.textContent = 'Edit Penimbangan';
        modalDescription.textContent =
            'Perbarui data transaksi penimbangan yang dipilih.';

        saveButton.textContent = 'Simpan Perubahan';
        saveButton.disabled = false;

        clearError();
        updateCalculation();
        openModal();
    };

    // Tombol tambah
    [
        'addTimbangBtn',
        'addTimbangBtnTop',
        'addTimbangEmptyBtn'
    ].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', openAddModal);
    });

    // Tombol edit
    document.querySelectorAll('[data-edit-timbang]').forEach((button) => {
        button.addEventListener('click', () => openEditModal(button));
    });

    // Tutup modal
    document.querySelectorAll('[data-close-timbang]').forEach((element) => {
        element.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    // Preview harga dan total
    typeSelect.addEventListener('change', updateCalculation);
    weightInput.addEventListener('input', updateCalculation);

    // Validasi ringan sebelum form dikirim ke Laravel
    form.addEventListener('submit', (event) => {
        clearError();

        const selected = typeSelect.options[typeSelect.selectedIndex];
        const weight = Number(weightInput.value || 0);

        if (!typeSelect.value) {
            event.preventDefault();
            showError('Silakan pilih jenis sampah terlebih dahulu.');
            typeSelect.focus();
            return;
        }

        if (selected.disabled) {
            event.preventDefault();
            showError('Jenis sampah tersebut sudah nonaktif dan tidak dapat digunakan.');
            typeSelect.focus();
            return;
        }

        if (!Number.isFinite(weight) || weight <= 0) {
            event.preventDefault();
            showError('Berat sampah harus lebih besar dari 0 kg.');
            weightInput.focus();
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';
    });

    // Pencarian tabel
    const filterRows = () => {
        if (!tableBody || !searchInput) return;

        const keyword = searchInput.value.trim().toLocaleLowerCase('id-ID');
        const rows = Array.from(tableBody.querySelectorAll('.timbang-data-row'));

        let visible = 0;

        rows.forEach((row) => {
            const text = row.textContent.toLocaleLowerCase('id-ID');
            const match = text.includes(keyword);

            row.hidden = !match;

            if (match) visible++;
        });

        if (visibleCount) visibleCount.textContent = visible;

        if (noResultRow) {
            noResultRow.remove();
            noResultRow = null;
        }

        if (rows.length > 0 && visible === 0) {
            noResultRow = document.createElement('tr');
            noResultRow.className = 'timbang-no-results';

            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.textContent = 'Tidak ada transaksi yang sesuai dengan pencarian.';

            noResultRow.appendChild(cell);
            tableBody.appendChild(noResultRow);
        }
    };

    searchInput?.addEventListener('input', filterRows);

    // Konfirmasi hapus
    document.querySelectorAll('[data-delete-form]').forEach((deleteForm) => {
        deleteForm.addEventListener('submit', (event) => {
            const confirmed = window.confirm(
                'Yakin ingin menghapus catatan penimbangan ini? Data yang dihapus tidak dapat dikembalikan.'
            );

            if (!confirmed) event.preventDefault();
        });
    });

    // Tutup notifikasi
    document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
        button.addEventListener('click', () => {
            button.closest('.timbang-alert')?.remove();
        });
    });

    // Animasi masuk menggunakan GSAP bila tersedia.
    const revealItems = document.querySelectorAll('[data-timbang-reveal]');

    if (window.gsap && revealItems.length) {
        window.gsap.from(revealItems, {
            opacity: 0,
            y: 22,
            duration: 0.65,
            stagger: 0.12,
            ease: 'power2.out',
            clearProps: 'all'
        });
    } else if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => observer.observe(item));
    }

    // Modal dibuka kembali bila validasi Laravel gagal.
    if (modal.dataset.autoOpen === 'true') {
        const old = config.oldInput || {};

        if (old.tanggal) dateInput.value = old.tanggal;
        if (old.jenis) typeSelect.value = String(old.jenis);
        if (old.berat) weightInput.value = old.berat;

        updateCalculation();
        openModal();
    } else {
        updateCalculation();
    }
});
