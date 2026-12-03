document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('distributionModal');
    const form = document.getElementById('distributionForm');
    const methodInput = document.getElementById('distributionMethod');
    const title = document.getElementById('distributionModalTitle');
    const submitButton = document.getElementById('distributionSubmit');
    const photoInput = document.getElementById('distributionPhoto');
    const photoPreview = document.getElementById('photoPreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const existingPhotoNote = document.getElementById('existingPhotoNote');

    if (!modal || !form) return;

    const fields = {
        date: document.getElementById('distributionDate'),
        name: document.getElementById('distributionName'),
        category: document.getElementById('distributionCategory'),
        amount: document.getElementById('distributionAmount'),
        note: document.getElementById('distributionNote'),
    };

    let previewUrl = null;

    const clearPreview = () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        photoPreview.src = '';
        photoPreview.hidden = true;
        uploadPlaceholder.hidden = false;
    };

    const showPreview = (src) => {
        if (!src) {
            clearPreview();
            return;
        }

        photoPreview.src = src;
        photoPreview.hidden = false;
        uploadPlaceholder.hidden = true;
    };

    const openModal = () => {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        window.setTimeout(() => fields.date?.focus(), 100);
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    const resetForm = () => {
        form.reset();
        form.action = form.dataset.storeUrl || form.getAttribute('action');
        methodInput.value = 'POST';
        title.textContent = 'Tambah Penyaluran';
        submitButton.textContent = 'Simpan Penyaluran';
        existingPhotoNote.hidden = true;
        clearPreview();
    };

    document.querySelectorAll('[data-open-add]').forEach((button) => {
        button.addEventListener('click', () => {
            resetForm();
            openModal();
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    document.querySelectorAll('[data-edit-distribution]').forEach((button) => {
        button.addEventListener('click', () => {
            resetForm();

            const id = button.dataset.id;
            form.action = `/admin/penyaluran/${id}`;
            methodInput.value = 'PUT';

            title.textContent = 'Edit Penyaluran';
            submitButton.textContent = 'Simpan Perubahan';

            fields.date.value = button.dataset.date || '';
            fields.name.value = button.dataset.name || '';
            fields.category.value = button.dataset.category || '';
            fields.amount.value = button.dataset.amount || '';
            fields.note.value = button.dataset.note || '';

            if (button.dataset.photo) {
                showPreview(button.dataset.photo);
                existingPhotoNote.hidden = false;
            }

            openModal();
        });
    });

    photoInput?.addEventListener('change', () => {
        const file = photoInput.files?.[0];

        if (!file) {
            clearPreview();
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Pilih foto dengan format JPG, PNG, atau WEBP.');
            photoInput.value = '';
            clearPreview();
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            photoInput.value = '';
            clearPreview();
            return;
        }

        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        showPreview(previewUrl);
        existingPhotoNote.hidden = true;
    });

    const searchInput = document.getElementById('distributionSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const cards = [...document.querySelectorAll('[data-distribution-card]')];
    const noResults = document.getElementById('distributionNoResults');

    const filterCards = () => {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const category = categoryFilter?.value || '';
        let visible = 0;

        cards.forEach((card) => {
            const matchesKeyword = (card.dataset.search || '').includes(keyword);
            const matchesCategory = !category || card.dataset.category === category;
            const show = matchesKeyword && matchesCategory;

            card.hidden = !show;
            if (show) visible++;
        });

        if (noResults) noResults.hidden = visible !== 0;
    };

    searchInput?.addEventListener('input', filterCards);
    categoryFilter?.addEventListener('change', filterCards);

    const revealItems = document.querySelectorAll('[data-reveal-card]');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        revealItems.forEach((item, index) => {
            item.style.transitionDelay = `${Math.min(index % 4, 3) * 65}ms`;
            observer.observe(item);
        });
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    // Jika validasi Laravel gagal, tampilkan kembali modal dengan input lama.
    if (document.querySelector('.notice-error')) {
        openModal();
    }

    form.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
    });
});
