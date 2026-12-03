import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
).matches;

// Indikator progres scroll.
const progressBar = document.querySelector('.admin-scroll-progress');

function updateProgress() {
    if (!progressBar) return;

    const maxScroll =
        document.documentElement.scrollHeight - window.innerHeight;

    const progress = maxScroll > 0
        ? (window.scrollY / maxScroll) * 100
        : 0;

    progressBar.style.width =
        `${Math.min(100, Math.max(0, progress))}%`;
}

window.addEventListener('scroll', updateProgress, { passive: true });
window.addEventListener('resize', updateProgress);
updateProgress();

// Navigasi menuju bagian halaman.
document.querySelectorAll('[data-scroll-target]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const selector = link.getAttribute('data-scroll-target');
        const target = selector ? document.querySelector(selector) : null;

        if (!target) return;

        event.preventDefault();
        target.scrollIntoView({
            behavior: reduceMotion ? 'auto' : 'smooth',
            block: 'start',
        });
    });
});

if (!reduceMotion) {
    // Judul bagian dipecah menjadi kata-kata untuk animasi.
    document.querySelectorAll(
        '.section-heading h2, .feature-heading h2'
    ).forEach((heading) => {
        if (heading.dataset.wordsReady) return;

        const words = heading.textContent.trim().split(/\s+/);
        heading.textContent = '';
        heading.classList.add('word-reveal');
        heading.dataset.wordsReady = 'true';

        words.forEach((word) => {
            const span = document.createElement('span');
            span.className = 'word';
            span.textContent = word;
            heading.appendChild(span);
        });

        gsap.fromTo(
            heading.querySelectorAll('.word'),
            { yPercent: 110, opacity: 0, rotateX: -25 },
            {
                yPercent: 0,
                opacity: 1,
                rotateX: 0,
                duration: 0.7,
                stagger: 0.07,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });

    // Kartu statistik dan menu muncul berurutan.
    document.querySelectorAll('.stats, .feature-grid').forEach((grid) => {
        const cards = grid.querySelectorAll('[data-reveal-card]');

        if (!cards.length) return;

        gsap.fromTo(
            cards,
            { y: 24, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.65,
                stagger: 0.08,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: grid,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });

    // Animasi pembuka hero.
    gsap.fromTo(
        '.hero .hero-content > *',
        { y: 18, opacity: 0 },
        {
            y: 0,
            opacity: 1,
            duration: 0.7,
            stagger: 0.09,
            ease: 'power2.out',
            delay: 0.12,
        }
    );
}

window.addEventListener('load', () => {
    ScrollTrigger.refresh();
});
