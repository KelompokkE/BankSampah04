import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const csrf = document.querySelector('meta[name="csrf-token"]').content;

const tableBody = document.getElementById('nasabahTableBody');
const searchInput = document.getElementById('searchNasabah');
const totalNasabah = document.getElementById('totalNasabah');
const visibleCount = document.getElementById('visibleCount');

const modal = document.getElementById('nasabahModal');
const deleteModal = document.getElementById('deleteModal');
const form = document.getElementById('nasabahForm');

const formError = document.getElementById('formError');
const toast = document.getElementById('nasabahToast');

const storeUrl = '/admin/nasabah';
const updateTemplate = '/admin/nasabah/__ID__';
const deleteTemplate = '/admin/nasabah/__ID__';
const historyTemplate = '/admin/nasabah/__ID__/riwayat';

let nasabahData = [];
let selectedDeleteId = null;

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

function showToast(message, isError = false) {
    toast.textContent = message;
    toast.classList.toggle('error', isError);
    toast.classList.add('show');

    window.setTimeout(() => {
        toast.classList.remove('show');
    }, 3200);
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
    formError.classList.remove('show');
    formError.textContent = '';
}

function openDeleteModal(id, name) {
    selectedDeleteId = id;
    document.getElementById('deleteNasabahName').textContent = name;

    deleteModal.classList.add('open');
    deleteModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    deleteModal.classList.remove('open');
    deleteModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    selectedDeleteId = null;
}

document.querySelectorAll('[data-close-modal]').forEach((button) => {
    button.addEventListener('click', closeModal);
});

document.querySelectorAll('[data-close-delete]').forEach((button) => {
    button.addEventListener('click', closeDeleteModal);
});

function formatDate(value) {
    if (!value) return '-';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) return '-';

    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(date);
}

function animateRows() {
    if (reduceMotion) return;

    gsap.fromTo(
        '#nasabahTableBody tr',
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

function renderTable(data) {
    const keyword = searchInput.value.trim().toLowerCase();

    const filtered = data.filter((item) => {
        const searchable = [
            item.kode_nasabah,
            item.nama,
            item.alamat,
            item.rt,
            item.no_telepon,
        ].join(' ').toLowerCase();

        return searchable.includes(keyword);
    });

    visibleCount.textContent = filtered.length;

    if (!filtered.length) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="nasabah-empty">
                    <strong>Tidak ada data ditemukan</strong>
                    Coba gunakan kata kunci pencarian yang berbeda.
                </td>
            </tr>
        `;
        return;
    }

    tableBody.innerHTML = filtered.map((item, index) => {
        const id = Number(item.id);
        const name = escapeHTML(item.nama);
        const code = escapeHTML(item.kode_nasabah);
        const address = escapeHTML(item.alamat);
        const rt = escapeHTML(item.rt);
        const phone = escapeHTML(item.no_telepon || '-');
        const date = formatDate(item.tanggal_daftar || item.created_at);

        return `
            <tr>
                <td>${index + 1}</td>
                <td><span class="nasabah-code">${code}</span></td>
                <td class="nasabah-name">${name}</td>
                <td>${address}</td>
                <td><span class="nasabah-rt">RT ${rt}</span></td>
                <td>${phone}</td>
                <td>${date}</td>
                <td>
                    <div class="nasabah-actions">
                        <button
                            class="nasabah-action-btn nasabah-edit-btn"
                            data-action="edit"
                            data-id="${id}"
                            type="button"
                        >Edit</button>

                        <a
                            class="nasabah-action-btn nasabah-history-btn"
                            href="${historyTemplate.replace('__ID__', id)}"
                        >Riwayat</a>

                        <button
                            class="nasabah-action-btn nasabah-delete-btn"
                            data-action="delete"
                            data-id="${id}"
                            type="button"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');

    animateRows();
}

async function loadNasabah() {
    tableBody.innerHTML = `
        <tr>
            <td colspan="8" class="nasabah-loading">
                <span class="nasabah-loader"></span>
                Memuat data nasabah...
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
            throw new Error(result.message || 'Gagal mengambil data nasabah.');
        }

        nasabahData = result.data || [];
        totalNasabah.textContent = nasabahData.length.toLocaleString('id-ID');

        renderTable(nasabahData);
    } catch (error) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="nasabah-empty">
                    <strong>Data belum dapat dimuat</strong>
                    ${escapeHTML(error.message)}
                    <br><br>
                    <button class="nasabah-primary-btn" id="retryLoadBtn" type="button">
                        Coba Lagi
                    </button>
                </td>
            </tr>
        `;

        document.getElementById('retryLoadBtn')?.addEventListener('click', loadNasabah);
        showToast(error.message, true);
    }
}

function resetForm() {
    form.reset();
    document.getElementById('nasabahId').value = '';
    document.getElementById('modalTitle').textContent = 'Tambah Nasabah';
    document.getElementById('modalDescription').textContent =
        'Masukkan informasi nasabah baru.';
    document.getElementById('saveNasabahBtn').textContent = 'Simpan Data';
    formError.classList.remove('show');
    formError.textContent = '';
}

function openAddForm() {
    resetForm();
    openModal();
}

function openEditForm(id) {
    const item = nasabahData.find((data) => Number(data.id) === Number(id));

    if (!item) {
        showToast('Data nasabah tidak ditemukan.', true);
        return;
    }

    resetForm();

    document.getElementById('nasabahId').value = item.id;
    document.getElementById('kodeNasabah').value = item.kode_nasabah || '';
    document.getElementById('namaNasabah').value = item.nama || '';
    document.getElementById('alamatNasabah').value = item.alamat || '';
    document.getElementById('rtNasabah').value = item.rt || '';
    document.getElementById('teleponNasabah').value = item.no_telepon || '';

    document.getElementById('modalTitle').textContent = 'Edit Data Nasabah';
    document.getElementById('modalDescription').textContent =
        'Perbarui informasi nasabah yang dipilih.';
    document.getElementById('saveNasabahBtn').textContent = 'Simpan Perubahan';

    openModal();
}

document.getElementById('addNasabahBtn').addEventListener('click', openAddForm);
document.getElementById('addNasabahBtnTop').addEventListener('click', openAddForm);

searchInput.addEventListener('input', () => renderTable(nasabahData));

tableBody.addEventListener('click', (event) => {
    const button = event.target.closest('[data-action]');

    if (!button) return;

    const id = Number(button.dataset.id);
    const action = button.dataset.action;

    if (action === 'edit') {
        openEditForm(id);
    }

    if (action === 'delete') {
        const item = nasabahData.find((data) => Number(data.id) === id);

        if (item) {
            openDeleteModal(id, item.nama);
        }
    }
});

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const id = document.getElementById('nasabahId').value;
    const isEdit = Boolean(id);

    const payload = {
        kode_nasabah: document.getElementById('kodeNasabah').value.trim(),
        nama: document.getElementById('namaNasabah').value.trim(),
        alamat: document.getElementById('alamatNasabah').value.trim(),
        rt: document.getElementById('rtNasabah').value,
        no_telepon: document.getElementById('teleponNasabah').value.trim(),
    };

    const saveButton = document.getElementById('saveNasabahBtn');
    saveButton.disabled = true;
    saveButton.textContent = 'Menyimpan...';

    formError.classList.remove('show');
    formError.textContent = '';

    try {
        const url = isEdit
            ? updateTemplate.replace('__ID__', id)
            : storeUrl;

        const response = await fetch(url, {
            method: isEdit ? 'PUT' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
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
        resetForm();
        await loadNasabah();
        showToast(result.message || 'Data nasabah berhasil disimpan.');
    } catch (error) {
        formError.textContent = error.message;
        formError.classList.add('show');
    } finally {
        saveButton.disabled = false;
        saveButton.textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Data';
    }
});

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    if (!selectedDeleteId) return;

    const button = document.getElementById('confirmDeleteBtn');
    button.disabled = true;
    button.textContent = 'Menghapus...';

    try {
        const response = await fetch(
            deleteTemplate.replace('__ID__', selectedDeleteId),
            {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Data gagal dihapus.');
        }

        closeDeleteModal();
        await loadNasabah();
        showToast(result.message || 'Data nasabah berhasil dihapus.');
    } catch (error) {
        closeDeleteModal();
        showToast(error.message, true);
    } finally {
        button.disabled = false;
        button.textContent = 'Ya, Hapus';
    }
});

// Animasi halaman dengan GSAP.
if (!reduceMotion) {
    gsap.from('.nasabah-topbar > *', {
        opacity: 0,
        y: 15,
        duration: .65,
        stagger: .1,
        ease: 'power3.out',
    });

    gsap.from('.nasabah-hero-content > *', {
        opacity: 0,
        y: 18,
        duration: .7,
        stagger: .1,
        delay: .12,
        ease: 'power3.out',
    });

    gsap.from('.nasabah-hero-decoration', {
        opacity: 0,
        scale: .8,
        duration: .8,
        delay: .25,
        ease: 'back.out(1.5)',
    });

    gsap.from('[data-nasabah-reveal]', {
        opacity: 0,
        y: 25,
        duration: .65,
        stagger: .12,
        delay: .2,
        ease: 'power2.out',
    });

    gsap.from('.nasabah-table-section', {
        scrollTrigger: {
            trigger: '.nasabah-table-section',
            start: 'top 90%',
            once: true,
        },
        opacity: 0,
        y: 25,
        duration: .65,
        ease: 'power2.out',
    });
}

loadNasabah();
