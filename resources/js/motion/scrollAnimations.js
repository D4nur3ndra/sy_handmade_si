import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initScrollAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // 1. Section Header Reveals
    const sectionHeaders = document.querySelectorAll('.motion-section-header');
    sectionHeaders.forEach((header) => {
        const kicker = header.querySelector('.motion-kicker');
        const title = header.querySelector('.motion-title');
        const desc = header.querySelector('.motion-desc');

        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: header,
                start: 'top 88%',
                toggleActions: 'play none none none',
            },
        });

        if (kicker) {
            tl.fromTo(kicker, { opacity: 0, y: 15 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power2.out' });
        }
        if (title) {
            tl.fromTo(title, { opacity: 0, y: 25 }, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }, kicker ? '-=0.4' : 0);
        }
        if (desc) {
            tl.fromTo(desc, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power2.out' }, '-=0.4');
        }
    });

    // 2. Staggered Grid Cards Entrance
    const motionGrids = document.querySelectorAll('.motion-grid');
    motionGrids.forEach((grid) => {
        const cards = grid.querySelectorAll('.motion-card');
        if (cards.length > 0) {
            gsap.fromTo(
                cards,
                { opacity: 0, y: 35, scale: 0.98 },
                {
                    opacity: 1,
                    y: 0,
                    scale: 1,
                    duration: 0.75,
                    stagger: 0.08,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: grid,
                        start: 'top 85%',
                        toggleActions: 'play none none none',
                    },
                }
            );
        }
    });

    // 3. Subtle Parallax for Images and Visual Elements
    const parallaxImages = document.querySelectorAll('[data-parallax]');
    parallaxImages.forEach((el) => {
        const speed = parseFloat(el.getAttribute('data-parallax')) || 15;
        gsap.to(el, {
            yPercent: speed,
            ease: 'none',
            scrollTrigger: {
                trigger: el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1.2,
            },
        });
    });

    // 4. Navbar dynamic backdrop styling on scroll
    const mainNav = document.getElementById('main-nav');
    if (mainNav) {
        ScrollTrigger.create({
            start: 'top -20',
            onUpdate: (self) => {
                if (self.progress > 0) {
                    mainNav.classList.add('shadow-md', 'bg-white/95');
                    mainNav.classList.remove('bg-white/85');
                } else {
                    mainNav.classList.remove('shadow-md', 'bg-white/95');
                    mainNav.classList.add('bg-white/85');
                }
            },
        });
    }

    // Refresh ScrollTrigger after dynamic resources settle
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });
}
