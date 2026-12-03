import '../css/rekap-bulanan.css';

document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('[data-rekap-reveal]');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -35px 0px',
        });

        revealItems.forEach((item, index) => {
            item.style.transitionDelay = `${Math.min(index % 4, 3) * 75}ms`;
            observer.observe(item);
        });
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const printButton = document.getElementById('printRekapBtn');

    if (printButton) {
        printButton.addEventListener('click', () => {
            window.print();
        });
    }

    const filterForm = document.querySelector('.rekap-filter-form');
    const yearInput = document.getElementById('tahun');

    if (filterForm && yearInput) {
        filterForm.addEventListener('submit', (event) => {
            const year = Number(yearInput.value);

            if (!Number.isInteger(year) || year < 2000 || year > 2100) {
                event.preventDefault();
                yearInput.focus();
                yearInput.setCustomValidity('Masukkan tahun antara 2000 sampai 2100.');
                yearInput.reportValidity();
                return;
            }

            yearInput.setCustomValidity('');
        });

        yearInput.addEventListener('input', () => {
            yearInput.setCustomValidity('');
        });
    }
});
