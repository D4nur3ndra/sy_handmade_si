import './bootstrap';
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';
import { initMotion } from './motion';

window.Alpine = Alpine;
window.lucide = { createIcons, icons };
window.Chart = Chart;

// Auto initialize Lucide icons and Motion engine
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
    initMotion();
});

// Re-run Lucide on Alpine mutations or dynamic content
document.addEventListener('alpine:initialized', () => {
    createIcons({ icons });
});

Alpine.start();
