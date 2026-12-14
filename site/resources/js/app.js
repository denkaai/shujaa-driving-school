import Alpine from 'alpinejs';
import heroSlider from './hero';

window.Alpine = Alpine;
Alpine.data('heroSlider', heroSlider);
Alpine.start();

// Subtle reveal-on-scroll (disabled when prefers-reduced-motion is set)
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealElements = document.querySelectorAll('.reveal');

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    revealElements.forEach((el) => el.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );

    revealElements.forEach((el) => observer.observe(el));
}
