import '../css/laporan-kegiatan.css';

document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('[data-laporan-reveal]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        revealItems.forEach((item) => observer.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const toast = document.getElementById('laporanToast');
    if (toast && toast.textContent.trim()) {
        requestAnimationFrame(() => toast.classList.add('is-visible'));
        window.setTimeout(() => toast.classList.remove('is-visible'), 4000);
    }

    const description = document.getElementById('laporanDeskripsi');
    const charCount = document.getElementById('laporanCharCount');
    if (description && charCount) {
        const updateCount = () => { charCount.textContent = description.value.length; };
        description.addEventListener('input', updateCount);
        updateCount();
    }

    const input = document.getElementById('laporanFoto');
    const dropzone = document.getElementById('laporanDropzone');
    const previewWrap = document.getElementById('laporanPreviewWrap');
    const preview = document.getElementById('laporanPreview');
    const fileName = document.getElementById('laporanFileName');
    const fileSize = document.getElementById('laporanFileSize');
    const removeButton = document.getElementById('laporanRemovePhoto');
    let previewUrl = null;

    const clearPreview = () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        if (input) input.value = '';
        if (preview) preview.removeAttribute('src');
        if (previewWrap) previewWrap.hidden = true;
    };

    const showFile = (file) => {
        if (!file) return;
        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            alert('Format foto harus JPG atau PNG.');
            clearPreview();
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            clearPreview();
            return;
        }
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        fileName.textContent = file.name;
        fileSize.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
        previewWrap.hidden = false;
    };

    if (input) input.addEventListener('change', () => showFile(input.files[0]));
    if (removeButton) removeButton.addEventListener('click', clearPreview);

    if (dropzone && input) {
        ['dragenter', 'dragover'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropzone.classList.add('is-dragging');
            });
        });
        ['dragleave', 'drop'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropzone.classList.remove('is-dragging');
            });
        });
        dropzone.addEventListener('drop', (event) => {
            const file = event.dataTransfer?.files?.[0];
            if (!file) return;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            showFile(file);
        });
    }

    document.querySelectorAll('[data-laporan-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!confirm('Yakin ingin menghapus laporan ini? Foto dokumentasi yang terkait juga akan dihapus.')) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('.laporan-card-image img').forEach((image) => {
        image.addEventListener('error', () => {
            image.style.display = 'none';
        });
    });
});
