import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initHeroAnimation() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const heroSection = document.querySelector('.hero-section');
    if (!heroSection) return;

    const tl = gsap.timeline({
        defaults: {
            ease: 'power3.out',
        },
    });

    // 0. Background image subtle zoom-in entrance
    const heroBgImage = heroSection.querySelector('.hero-bg-photo');
    if (heroBgImage) {
        tl.fromTo(
            heroBgImage,
            { scale: 1.08, opacity: 0.6 },
            { scale: 1.0, opacity: 1.0, duration: 1.6, ease: 'power2.out' },
            0
        );

        // Subtle scroll parallax on background photo
        gsap.to(heroBgImage, {
            yPercent: 12,
            ease: 'none',
            scrollTrigger: {
                trigger: heroSection,
                start: 'top top',
                end: 'bottom top',
                scrub: 1.2,
            },
        });
    }

    // 1. Heading lines reveal (Dinevo masked text effect)
    const titleLines = heroSection.querySelectorAll('.hero-title-line');
    if (titleLines.length > 0) {
        tl.fromTo(
            titleLines,
            { y: '110%', opacity: 0 },
            { y: '0%', opacity: 1, duration: 0.95, stagger: 0.12, ease: 'power3.out' },
            0.2
        );
    }

    // 2. CTA buttons staggered entrance
    const heroCtas = heroSection.querySelectorAll('.hero-cta');
    if (heroCtas.length > 0) {
        tl.fromTo(
            heroCtas,
            { opacity: 0, y: 20, scale: 0.96 },
            { opacity: 1, y: 0, scale: 1, duration: 0.7, stagger: 0.1, ease: 'back.out(1.4)' },
            '-=0.4'
        );
    }
}
