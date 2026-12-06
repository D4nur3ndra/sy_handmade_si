import { initSmoothScroll } from './smoothScroll';
import { initHeroAnimation } from './heroAnimation';
import { initScrollAnimations } from './scrollAnimations';

export function initMotion() {
    // Respect user's preference for reduced motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // Initialize smooth scrolling
    initSmoothScroll();

    // Initialize hero entrance animation
    initHeroAnimation();

    // Initialize scroll-triggered reveals and micro-interactions
    initScrollAnimations();
}
