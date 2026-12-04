import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

const renderLucideIcons = (opts = {}) => {
    createIcons({ icons, ...opts });
};

window.lucide = {
    createIcons: renderLucideIcons,
    icons,
};

window.refreshIcons = renderLucideIcons;

document.addEventListener('DOMContentLoaded', () => {
    renderLucideIcons();
});

Alpine.start();
