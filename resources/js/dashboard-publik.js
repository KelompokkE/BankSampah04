import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// ==========================================
// 1. PENGATURAN ANIMASI
// ==========================================

const reduceMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
).matches;

// Hubungkan GSAP ScrollTrigger dengan Lenis.
ScrollTrigger.config({
    ignoreMobileResize: true,
});

// ==========================================
// 2. SMOOTH SCROLL MENGGUNAKAN LENIS
// ==========================================

const lenis = new Lenis({
    autoRaf: true,
    duration: reduceMotion ? 0.4 : 1.15,
    smoothWheel: !reduceMotion,
    anchors: false,
});

// Sinkronisasi posisi scroll Lenis dengan ScrollTrigger.
lenis.on('scroll', () => {
    ScrollTrigger.update();
});

// Navigasi menuju bagian dashboard.
document.querySelectorAll('[data-scroll-target]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const selector = link.getAttribute('data-scroll-target');
        const target = selector
            ? document.querySelector(selector)
            : null;

        if (!target) return;

        event.preventDefault();

        lenis.scrollTo(target, {
            offset: -18,
            duration: reduceMotion ? 0.4 : 1.1,
        });
    });
});

// ==========================================
// 3. SCROLL PROGRESS DAN PARALLAX HERO
// ==========================================

function updateScrollEffects(scrollY = window.scrollY) {
    const scrollable =
        document.documentElement.scrollHeight - window.innerHeight;

    const progress = scrollable > 0
        ? Math.min(1, Math.max(0, scrollY / scrollable))
        : 0;

    document.documentElement.style.setProperty(
        '--scroll-progress',
        `${progress * 100}%`
    );

    const hero = document.querySelector('.hero');

    if (hero && !reduceMotion) {
        const heroBottom = hero.offsetTop + hero.offsetHeight;

        if (scrollY < heroBottom) {
            hero.style.setProperty(
                '--hero-parallax',
                `${scrollY * 0.18}px`
            );
        }
    }
}

lenis.on('scroll', ({ scroll }) => {
    updateScrollEffects(scroll);
});

window.addEventListener('resize', () => {
    updateScrollEffects();
});

updateScrollEffects();

// ==========================================
// 4. NAVIGASI AKTIF SESUAI POSISI SCROLL
// ==========================================

const sectionIds = [
    'beranda',
    'kegiatan',
    'rekap',
    'penyaluran',
    'lokasi',
];

const menuLinks = document.querySelectorAll(
    '.sidebar [data-scroll-target]'
);

const observedSections = sectionIds
    .map((id) => document.getElementById(id))
    .filter(Boolean);

if ('IntersectionObserver' in window && observedSections.length) {
    const observer = new IntersectionObserver(
        (entries) => {
            const visible = entries
                .filter((entry) => entry.isIntersecting)
                .sort(
                    (a, b) =>
                        a.boundingClientRect.top -
                        b.boundingClientRect.top
                );

            if (visible.length) {
                const activeId = visible[0].target.id;

                menuLinks.forEach((link) => {
                    link.classList.toggle(
                        'active',
                        link.getAttribute('data-scroll-target') ===
                            `#${activeId}`
                    );
                });
            }
        },
        {
            rootMargin: '-22% 0px -58% 0px',
            threshold: 0,
        }
    );

    observedSections.forEach((section) => {
        observer.observe(section);
    });
}

// ==========================================
// 5. ANIMASI GSAP DAN SCROLLTRIGGER
// ==========================================

if (!reduceMotion) {

    // --------------------------------------
    // HERO: ANIMASI PEMBUKA
    // --------------------------------------

    const heroTimeline = gsap.timeline({
        defaults: {
            ease: 'power3.out',
        },
    });

    heroTimeline
        .from('.hero-topbar', {
            y: -20,
            opacity: 0,
            duration: 0.7,
        })
        .from('.hero-kicker', {
            y: 22,
            opacity: 0,
            duration: 0.65,
        }, '-=0.35')
        .from('.hero h1', {
            y: 45,
            opacity: 0,
            duration: 1,
        }, '-=0.35')
        .from('.hero-description', {
            y: 22,
            opacity: 0,
            duration: 0.7,
        }, '-=0.55')
        .from('.hero-actions .button', {
            y: 18,
            opacity: 0,
            duration: 0.6,
            stagger: 0.12,
        }, '-=0.4')
        .from('.hero-location', {
            x: 28,
            opacity: 0,
            duration: 0.75,
        }, '-=0.35')
        .from('.hero-bottom-note', {
            y: 15,
            opacity: 0,
            duration: 0.6,
        }, '-=0.3');

    // --------------------------------------
    // FUNGSI ANIMASI SAAT SCROLL
    // --------------------------------------

    function revealOnScroll(
        selector,
        trigger,
        options = {}
    ) {
        const elements = gsap.utils.toArray(selector);

        if (!elements.length) return;

        gsap.fromTo(
            elements,
            {
                y: options.y ?? 32,
                x: options.x ?? 0,
                opacity: 0,
                scale: options.scale ?? 1,
            },
            {
                y: 0,
                x: 0,
                opacity: 1,
                scale: 1,
                duration: options.duration ?? 0.75,
                stagger: options.stagger ?? 0.12,
                ease: options.ease ?? 'power3.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: trigger,
                    start: options.start ?? 'top 86%',
                    once: true,
                },
            }
        );
    }

    // --------------------------------------
    // TENTANG KAMI
    // --------------------------------------

    revealOnScroll(
        '.intro-section .section-heading',
        '.intro-section',
        { y: 38, duration: 0.85 }
    );

    revealOnScroll(
        '.intro-section .intro-copy > *',
        '.intro-section .intro-copy',
        { y: 24, stagger: 0.15 }
    );

    // --------------------------------------
    // STATISTIK BULANAN
    // --------------------------------------

    revealOnScroll(
        '.stats-heading > *',
        '.stats-section',
        { y: 25, stagger: 0.15 }
    );

    revealOnScroll(
        '.stat-card',
        '.stats-grid',
        {
            y: 45,
            stagger: 0.13,
            duration: 0.85,
        }
    );

    // --------------------------------------
    // LAPORAN KEGIATAN
    // --------------------------------------

    revealOnScroll(
        '.reports-section .section-topline > *',
        '.reports-section',
        { y: 28, stagger: 0.15 }
    );

    revealOnScroll(
        '.report-card',
        '.report-carousel',
        {
            y: 38,
            stagger: 0.16,
            duration: 0.85,
        }
    );

    revealOnScroll(
        '.reports-section .empty-state',
        '.reports-section .empty-state',
        { y: 20 }
    );

    // --------------------------------------
    // REKAP BULANAN
    // --------------------------------------

    revealOnScroll(
        '.recap-intro > *',
        '.recap-section',
        { y: 30, stagger: 0.14 }
    );

    revealOnScroll(
        '.recap-panel',
        '.recap-panels',
        {
            y: 42,
            stagger: 0.18,
            duration: 0.85,
        }
    );

    // --------------------------------------
    // PENYALURAN HASIL
    // --------------------------------------

    revealOnScroll(
        '.distribution-section .section-topline > *',
        '.distribution-section',
        { y: 28, stagger: 0.15 }
    );

    revealOnScroll(
        '.distribution-card',
        '.distribution-grid',
        {
            y: 38,
            stagger: 0.15,
            duration: 0.8,
        }
    );

    revealOnScroll(
        '.recent-distributions',
        '.recent-distributions',
        { y: 35, duration: 0.85 }
    );

    revealOnScroll(
        '.distribution-list-row',
        '.distribution-list',
        {
            x: 24,
            y: 0,
            stagger: 0.12,
            duration: 0.7,
        }
    );

    revealOnScroll(
        '.distribution-section .empty-state',
        '.distribution-section .empty-state',
        { y: 20 }
    );

    // --------------------------------------
    // LOKASI BANK SAMPAH
    // --------------------------------------

    revealOnScroll(
        '.location-photo',
        '.location-section',
        {
            x: -45,
            y: 0,
            duration: 1,
        }
    );

    revealOnScroll(
        '.location-content > *',
        '.location-content',
        {
            x: 35,
            y: 0,
            stagger: 0.14,
            duration: 0.8,
        }
    );

    // --------------------------------------
    // FOOTER
    // --------------------------------------

    revealOnScroll(
        '.site-footer > *',
        '.site-footer',
        {
            y: 18,
            stagger: 0.12,
            duration: 0.65,
        }
    );
}

// ==========================================
// 6. CAROUSEL LAPORAN KEGIATAN
// ==========================================

const reportCarousel = document.querySelector(
    '[data-report-carousel]'
);

const previousButton = document.querySelector(
    '[data-carousel-prev]'
);

const nextButton = document.querySelector(
    '[data-carousel-next]'
);

if (reportCarousel) {
    const scrollCarousel = (direction) => {
        const card = reportCarousel.querySelector('.report-card');

        if (!card) return;

        const styles = window.getComputedStyle(reportCarousel);

        const gap =
            parseFloat(styles.columnGap || styles.gap) || 18;

        reportCarousel.scrollBy({
            left: direction * (
                card.getBoundingClientRect().width + gap
            ),
            behavior: reduceMotion ? 'auto' : 'smooth',
        });
    };

    previousButton?.addEventListener('click', () => {
        scrollCarousel(-1);
    });

    nextButton?.addEventListener('click', () => {
        scrollCarousel(1);
    });
} else {
    previousButton?.setAttribute('disabled', 'disabled');
    nextButton?.setAttribute('disabled', 'disabled');
}

// ==========================================
// 7. REFRESH SCROLLTRIGGER SETELAH LOAD
// ==========================================

window.addEventListener('load', () => {
    updateScrollEffects();
    ScrollTrigger.refresh();
});

// Memperbarui posisi trigger setelah ukuran halaman berubah.
if (document.fonts?.ready) {
    document.fonts.ready.then(() => {
        ScrollTrigger.refresh();
    });
}
