import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
const config = window.pengumpulanConfig || {};
const wasteTypes = config.jenisSampah || [];

const tableBody = document.getElementById('pengumpulanTableBody');
const searchInput = document.getElementById('searchPengumpulan');
const modal = document.getElementById('pengumpulanModal');
const form = document.getElementById('pengumpulanForm');
const detailList = document.getElementById('pgDetailList');
const errorBox = document.getElementById('pgFormError');
const toast = document.getElementById('pgToast');
const submitBtn = document.getElementById('pgSubmitBtn');

const storeUrl = '/admin/pengumpulan';
const updateUrl = id => `/admin/pengumpulan/${id}`;
const deleteUrl = id => `/admin/pengumpulan/${id}`;

let records = [];
let filteredRecords = [];

const reduceMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
).matches;

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[char]);
}

function formatDate(value) {
    if (!value) return '-';

    const datePart = String(value).slice(0, 10);
    const [year, month, day] = datePart.split('-').map(Number);

    if (!year || !month || !day) return '-';

    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(new Date(year, month - 1, day));
}

function formatWeight(value) {
    return Number(value || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

function showToast(message, isError = false) {
    toast.textContent = message;
    toast.classList.toggle('error', isError);
    toast.classList.add('show');

    window.setTimeout(() => toast.classList.remove('show'), 3200);
}

function showError(message) {
    errorBox.textContent = message;
    errorBox.classList.add('show');
}

function clearError() {
    errorBox.textContent = '';
    errorBox.classList.remove('show');
}

function openModal() {
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    clearError();
}

document.querySelectorAll('[data-pg-close]').forEach(button => {
    button.addEventListener('click', closeModal);
});

function createDetailRow(selectedId = '', weight = '') {
    const row = document.createElement('div');
    row.className = 'pg-detail-row';

    const options = wasteTypes.map(item => `
        <option value="${item.id}" ${String(item.id) === String(selectedId) ? 'selected' : ''}>
            ${escapeHTML(item.nama)}
        </option>
    `).join('');

    row.innerHTML = `
        <select class="pg-detail-type" required>
            <option value="">Pilih jenis sampah</option>
            ${options}
        </select>
        <input class="pg-detail-weight" type="number" min="0.01"
            step="0.01" placeholder="Berat (kg)" required
            value="${escapeHTML(weight)}">
        <button type="button" class="pg-remove-detail" title="Hapus jenis">×</button>
    `;

    row.querySelector('.pg-remove-detail').addEventListener('click', () => {
        if (detailList.children.length <= 1) {
            showError('Minimal harus ada satu jenis sampah.');
            return;
        }

        row.remove();
        updateTotal();
        clearError();
    });

    row.querySelector('.pg-detail-weight').addEventListener('input', updateTotal);
    detailList.appendChild(row);
    updateTotal();
}

function updateTotal() {
    const total = [...detailList.querySelectorAll('.pg-detail-weight')]
        .reduce((sum, input) => sum + (Number(input.value) || 0), 0);

    document.getElementById('pgTotalBerat').textContent =
        `${formatWeight(total)} kg`;
}

document.getElementById('addDetailBtn').addEventListener('click', () => {
    createDetailRow();
});

function resetForm() {
    form.reset();
    document.getElementById('pengumpulanId').value = '';
    document.getElementById('pgTanggal').value =
        new Date().toLocaleDateString('en-CA');

    detailList.innerHTML = '';
    createDetailRow();
    document.getElementById('pgModalTitle').textContent = 'Catat Pengumpulan';
    submitBtn.textContent = 'Simpan Pengumpulan';
    clearError();
}

function openCreateModal() {
    resetForm();
    openModal();
}

document.getElementById('addPengumpulanBtn')
    .addEventListener('click', openCreateModal);

document.getElementById('addPengumpulanBtnTop')
    .addEventListener('click', openCreateModal);

function renderTable(data) {
    filteredRecords = data;

    document.getElementById('visiblePengumpulan').textContent = data.length;

    if (!data.length) {
        tableBody.innerHTML = `
            <tr><td colspan="6" class="pg-empty">
                Belum ada data pengumpulan yang sesuai.
            </td></tr>
        `;
        return;
    }

    tableBody.innerHTML = data.map((item, index) => {
        const details = item.detail_pengumpulans || [];
        const total = details.reduce((sum, detail) =>
            sum + Number(detail.berat || 0), 0);

        const types = details.map(detail => `
            <span class="pg-type-chip">
                ${escapeHTML(detail.jenis_sampah?.nama || 'Jenis tidak tersedia')}
            </span>
        `).join('');

        const nasabah = item.nasabah || {};

        return `
            <tr>
                <td>${index + 1}</td>
                <td>${formatDate(item.tanggal_pengumpulan)}</td>
                <td>
                    <span class="pg-nasabah-name">${escapeHTML(nasabah.nama || '-')}</span>
                    <span class="pg-nasabah-code">${escapeHTML(nasabah.kode_nasabah || '')}</span>
                </td>
                <td><div class="pg-type-list">${types || '-'}</div></td>
                <td><span class="pg-weight">${formatWeight(total)} kg</span></td>
                <td>
                    <div class="pg-action-group">
                        <button class="pg-action-btn pg-edit-btn"
                            data-action="edit" data-id="${item.id}">Edit</button>
                        <button class="pg-action-btn pg-delete-btn"
                            data-action="delete" data-id="${item.id}">Hapus</button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');

    if (!reduceMotion) {
        gsap.fromTo('#pengumpulanTableBody tr',
            { opacity: 0, y: 8 },
            {
                opacity: 1,
                y: 0,
                duration: .3,
                stagger: .025,
                ease: 'power2.out',
            }
        );
    }
}

function updateSummary(data) {
    const participants = new Set();
    let totalWeight = 0;

    data.forEach(item => {
        if (item.nasabah_id) participants.add(item.nasabah_id);

        (item.detail_pengumpulans || []).forEach(detail => {
            totalWeight += Number(detail.berat || 0);
        });
    });

    document.getElementById('totalKunjungan').textContent = data.length;
    document.getElementById('totalBerat').textContent =
        `${formatWeight(totalWeight)} kg`;
    document.getElementById('totalNasabahAktif').textContent =
        participants.size;
}

function filterRecords() {
    const keyword = searchInput.value.trim().toLowerCase();

    const filtered = records.filter(item => {
        const nasabah = item.nasabah || {};
        const details = (item.detail_pengumpulans || [])
            .map(detail => detail.jenis_sampah?.nama || '')
            .join(' ');

        const text = [
            nasabah.nama,
            nasabah.kode_nasabah,
            nasabah.alamat,
            nasabah.rt,
            item.tanggal_pengumpulan,
            details,
        ].join(' ').toLowerCase();

        return text.includes(keyword);
    });

    renderTable(filtered);
}

searchInput.addEventListener('input', filterRecords);

async function loadPengumpulan() {
    tableBody.innerHTML = `
        <tr><td colspan="6" class="pg-loading">Memuat data pengumpulan...</td></tr>
    `;

    try {
        const response = await fetch(storeUrl, {
            headers: { Accept: 'application/json' },
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data.');
        }

        records = result.data || [];
        updateSummary(records);
        filterRecords();
    } catch (error) {
        tableBody.innerHTML = `
            <tr><td colspan="6" class="pg-empty">
                ${escapeHTML(error.message)}
            </td></tr>
        `;
        showToast(error.message, true);
    }
}

function editRecord(id) {
    const item = records.find(record => String(record.id) === String(id));
    if (!item) return;

    resetForm();

    document.getElementById('pengumpulanId').value = item.id;
    document.getElementById('pgNasabah').value = item.nasabah_id;
    document.getElementById('pgTanggal').value =
        String(item.tanggal_pengumpulan).slice(0, 10);

    detailList.innerHTML = '';

    (item.detail_pengumpulans || []).forEach(detail => {
        createDetailRow(detail.jenis_sampah_id, detail.berat);
    });

    if (!item.detail_pengumpulans?.length) {
        createDetailRow();
    }

    document.getElementById('pgModalTitle').textContent = 'Edit Pengumpulan';
    submitBtn.textContent = 'Simpan Perubahan';
    openModal();
}

async function deleteRecord(id) {
    const item = records.find(record => String(record.id) === String(id));
    if (!item) return;

    const name = item.nasabah?.nama || 'nasabah ini';

    if (!window.confirm(
        `Hapus catatan pengumpulan milik ${name} tanggal ${formatDate(item.tanggal_pengumpulan)}?`
    )) return;

    try {
        const response = await fetch(deleteUrl(id), {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal menghapus data.');
        }

        showToast(result.message);
        await loadPengumpulan();
    } catch (error) {
        showToast(error.message, true);
    }
}

tableBody.addEventListener('click', event => {
    const button = event.target.closest('[data-action]');
    if (!button) return;

    const id = button.dataset.id;

    if (button.dataset.action === 'edit') editRecord(id);
    if (button.dataset.action === 'delete') deleteRecord(id);
});

form.addEventListener('submit', async event => {
    event.preventDefault();
    clearError();

    const detail = [...detailList.querySelectorAll('.pg-detail-row')].map(row => ({
        jenis_sampah_id: row.querySelector('.pg-detail-type').value,
        berat: row.querySelector('.pg-detail-weight').value,
    }));

    const jenisIds = detail.map(item => item.jenis_sampah_id);

    if (detail.some(item => !item.jenis_sampah_id || !item.berat || Number(item.berat) <= 0)) {
        showError('Lengkapi jenis sampah dan berat dengan benar.');
        return;
    }

    if (new Set(jenisIds).size !== jenisIds.length) {
        showError('Jenis sampah yang sama tidak boleh dimasukkan dua kali. Gabungkan beratnya dalam satu baris.');
        return;
    }

    const id = document.getElementById('pengumpulanId').value;

    const payload = {
        nasabah_id: document.getElementById('pgNasabah').value,
        tanggal_pengumpulan: document.getElementById('pgTanggal').value,
        detail,
    };

    if (!payload.nasabah_id || !payload.tanggal_pengumpulan) {
        showError('Pilih nasabah dan tanggal pengumpulan.');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';

    try {
        const response = await fetch(id ? updateUrl(id) : storeUrl, {
            method: id ? 'PUT' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify(payload),
        });

        const result = await response.json();

        if (!response.ok) {
            if (result.errors) {
                const messages = Object.values(result.errors).flat();
                throw new Error(messages.join(' '));
            }

            throw new Error(result.message || 'Data gagal disimpan.');
        }

        closeModal();
        showToast(result.message || 'Data berhasil disimpan.');
        await loadPengumpulan();
    } catch (error) {
        showError(error.message);
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = id ? 'Simpan Perubahan' : 'Simpan Pengumpulan';
    }
});

if (!reduceMotion) {
    gsap.from('.pengumpulan-hero-content > *', {
        opacity: 0,
        y: 18,
        duration: .7,
        stagger: .12,
        ease: 'power2.out',
    });

    gsap.from('[data-pg-reveal]', {
        opacity: 0,
        y: 20,
        duration: .6,
        stagger: .12,
        delay: .2,
        ease: 'power2.out',
    });
}

loadPengumpulan();