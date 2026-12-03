import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const csrf = document.querySelector('meta[name="csrf-token"]').content;

const tableBody = document.getElementById('jenisTableBody');
const searchInput = document.getElementById('searchJenis');
const modal = document.getElementById('jenisModal');
const form = document.getElementById('jenisForm');
const formError = document.getElementById('jenisFormError');
const toast = document.getElementById('jenisToast');
const saveBtn = document.getElementById('jenisSaveBtn');

const storeUrl = '/admin/jenis-sampah';
const updateTemplate = '/admin/jenis-sampah/__ID__';
const statusTemplate = '/admin/jenis-sampah/__ID__/status';

let jenisData = [];
let editingId = null;
let toastTimer = null;

const reduceMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
).matches;

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[char]);
}

function formatRupiah(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value) || 0);
}

function showToast(message, isError = false) {
    toast.textContent = message;
    toast.classList.toggle('error', isError);
    toast.classList.add('show');

    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        toast.classList.remove('show');
    }, 3200);
}

function updateSummary() {
    const total = jenisData.length;
    const active = jenisData.filter((item) => Boolean(item.aktif)).length;
    const inactive = total - active;

    document.getElementById('totalJenis').textContent =
        total.toLocaleString('id-ID');

    document.getElementById('totalAktif').textContent =
        active.toLocaleString('id-ID');

    document.getElementById('totalNonaktif').textContent =
        inactive.toLocaleString('id-ID');
}

function animateRows() {
    if (reduceMotion) return;

    gsap.fromTo(
        '#jenisTableBody tr',
        { opacity: 0, y: 8 },
        {
            opacity: 1,
            y: 0,
            duration: .3,
            stagger: .035,
            ease: 'power2.out',
        }
    );
}

function renderTable() {
    const keyword = searchInput.value.trim().toLowerCase();

    const filtered = jenisData.filter((item) =>
        String(item.nama ?? '').toLowerCase().includes(keyword)
    );

    document.getElementById('visibleJenis').textContent =
        filtered.length.toLocaleString('id-ID');

    if (!filtered.length) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="5" class="jenis-empty">
                    <strong>Tidak ada jenis sampah ditemukan.</strong>
                    <br>
                    Coba gunakan kata kunci pencarian yang berbeda.
                </td>
            </tr>
        `;
        return;
    }

    tableBody.innerHTML = filtered.map((item, index) => {
        const id = Number(item.id);
        const name = escapeHTML(item.nama);
        const active = Boolean(item.aktif);

        return `
            <tr>
                <td class="jenis-number">${index + 1}</td>

                <td>
                    <div class="jenis-name-cell">
                        <span class="jenis-row-icon">♻</span>
                        <span>${name}</span>
                    </div>
                </td>

                <td class="jenis-price">
                    ${formatRupiah(item.harga_per_kg)}
                </td>

                <td>
                    <span class="jenis-status ${active ? 'active' : 'inactive'}">
                        ${active ? 'Aktif' : 'Nonaktif'}
                    </span>
                </td>

                <td>
                    <div class="jenis-actions">
                        <button
                            type="button"
                            class="jenis-action-btn jenis-edit-btn"
                            data-action="edit"
                            data-id="${id}"
                            title="Edit jenis sampah"
                        >Edit</button>

                        <button
                            type="button"
                            class="jenis-action-btn jenis-toggle-btn ${active ? 'deactivate' : 'activate'}"
                            data-action="toggle"
                            data-id="${id}"
                            data-active="${active ? '1' : '0'}"
                            title="${active ? 'Nonaktifkan' : 'Aktifkan'} jenis sampah"
                        >
                            ${active ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');

    animateRows();
}

async function loadJenis() {
    tableBody.innerHTML = `
        <tr>
            <td colspan="5" class="jenis-loading">
                <span class="jenis-loader"></span>
                Memuat data jenis sampah...
            </td>
        </tr>
    `;

    try {
        const response = await fetch(storeUrl, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data jenis sampah.');
        }

        jenisData = result.data || [];
        updateSummary();
        renderTable();
    } catch (error) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="5" class="jenis-empty">
                    <strong>Data belum dapat dimuat.</strong>
                    <br>${escapeHTML(error.message)}
                    <br><br>
                    <button class="jenis-primary-btn" id="retryJenisBtn" type="button">
                        Coba Lagi
                    </button>
                </td>
            </tr>
        `;

        document.getElementById('retryJenisBtn')
            ?.addEventListener('click', loadJenis);

        showToast(error.message, true);
    }
}

function openModal(item = null) {
    editingId = item ? Number(item.id) : null;

    document.getElementById('jenisModalTitle').textContent =
        item ? 'Edit Jenis Sampah' : 'Tambah Jenis Sampah';

    document.getElementById('jenisModalDescription').textContent =
        item
            ? 'Perbarui nama atau harga jenis sampah.'
            : 'Masukkan informasi kategori sampah baru.';

    document.getElementById('jenisNama').value = item?.nama ?? '';
    document.getElementById('jenisHarga').value = item?.harga_per_kg ?? '';

    formError.classList.remove('show');
    formError.textContent = '';

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    window.setTimeout(() => {
        document.getElementById('jenisNama').focus();
    }, 150);
}

function closeModal() {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';

    formError.classList.remove('show');
    formError.textContent = '';
    editingId = null;
}

function showFormError(message) {
    formError.textContent = message;
    formError.classList.add('show');
}

async function submitForm(event) {
    event.preventDefault();

    const nama = document.getElementById('jenisNama').value.trim();
    const harga = document.getElementById('jenisHarga').value;

    if (!nama || harga === '') {
        showFormError('Nama jenis sampah dan harga per kilogram wajib diisi.');
        return;
    }

    if (Number(harga) < 0 || !Number.isFinite(Number(harga))) {
        showFormError('Harga per kilogram harus berupa angka minimal 0.');
        return;
    }

    const isEdit = editingId !== null;
    const url = isEdit
        ? updateTemplate.replace('__ID__', editingId)
        : storeUrl;

    saveBtn.disabled = true;
    saveBtn.textContent = 'Menyimpan...';

    try {
        const response = await fetch(url, {
            method: isEdit ? 'PUT' : 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                nama,
                harga_per_kg: Number(harga),
            }),
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            const validationMessages = result.errors
                ? Object.values(result.errors).flat().join(' ')
                : result.message;

            throw new Error(
                validationMessages || 'Data jenis sampah gagal disimpan.'
            );
        }

        closeModal();
        await loadJenis();

        showToast(
            result.message || (
                isEdit
                    ? 'Jenis sampah berhasil diperbarui.'
                    : 'Jenis sampah berhasil ditambahkan.'
            )
        );
    } catch (error) {
        showFormError(error.message);
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Simpan Data';
    }
}

async function toggleStatus(id, currentlyActive) {
    const item = jenisData.find((data) => Number(data.id) === id);

    if (!item) return;

    const action = currentlyActive ? 'menonaktifkan' : 'mengaktifkan';

    if (!window.confirm(
        `Yakin ingin ${action} jenis sampah "${item.nama}"?`
    )) {
        return;
    }

    try {
        const response = await fetch(
            statusTemplate.replace('__ID__', id),
            {
                method: 'PATCH',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Status jenis sampah gagal diperbarui.'
            );
        }

        await loadJenis();
        showToast(result.message || 'Status jenis sampah berhasil diperbarui.');
    } catch (error) {
        showToast(error.message, true);
    }
}

/* EVENT LISTENERS */

document.getElementById('addJenisBtn')
    .addEventListener('click', () => openModal());

document.getElementById('addJenisBtnTop')
    .addEventListener('click', () => openModal());

document.querySelectorAll('[data-close-jenis]').forEach((element) => {
    element.addEventListener('click', closeModal);
});

form.addEventListener('submit', submitForm);

searchInput.addEventListener('input', renderTable);

tableBody.addEventListener('click', (event) => {
    const button = event.target.closest('[data-action]');
    if (!button) return;

    const id = Number(button.dataset.id);
    const action = button.dataset.action;
    const item = jenisData.find((data) => Number(data.id) === id);

    if (!item) return;

    if (action === 'edit') {
        openModal(item);
    }

    if (action === 'toggle') {
        toggleStatus(id, button.dataset.active === '1');
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && modal.classList.contains('open')) {
        closeModal();
    }
});

/* ANIMASI HALAMAN */

if (!reduceMotion) {
    gsap.from('.jenis-topbar > *', {
        opacity: 0,
        y: 15,
        duration: .6,
        stagger: .12,
        ease: 'power2.out',
    });

    gsap.from('.jenis-hero-content > *', {
        opacity: 0,
        y: 18,
        duration: .7,
        stagger: .1,
        delay: .15,
        ease: 'power3.out',
    });

    gsap.from('.jenis-summary-card', {
        opacity: 0,
        y: 22,
        duration: .55,
        stagger: .12,
        delay: .25,
        ease: 'power2.out',
    });

    gsap.from('.jenis-table-section', {
        scrollTrigger: {
            trigger: '.jenis-table-section',
            start: 'top 90%',
            once: true,
        },
        opacity: 0,
        y: 22,
        duration: .65,
        ease: 'power2.out',
    });

    gsap.from('.jenis-info', {
        scrollTrigger: {
            trigger: '.jenis-info',
            start: 'top 95%',
            once: true,
        },
        opacity: 0,
        y: 15,
        duration: .55,
        ease: 'power2.out',
    });
}

loadJenis();