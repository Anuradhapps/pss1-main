// Alpine.js (single bundled instance)
import Alpine from 'alpinejs';
import Collapse from '@alpinejs/collapse';

// Flatpickr date picker
import flatpickr from 'flatpickr';
window.flatpickr = flatpickr;

Alpine.plugin(Collapse);

if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}

// Unified NPSS Chart.js Design System (Forest Green + Deep Navy + Warm Neutral)
window.NPSS_CHART_PALETTE = [
    '#176B50', // Primary Forest Green
    '#172B3A', // Secondary Deep Navy
    '#3478A5', // Semantic Info
    '#B87922', // Semantic Warning
    '#C34D4D', // Semantic Danger
    '#25845A', // Semantic Success
    '#68756F', // Secondary Warm Neutral
    '#249B74', // Light Forest Accent
];

window.NPSS_PEST_COLORS = {
    thrips: '#3478A5',
    gallMidge: '#B87922',
    leaffolder: '#176B50',
    yellowStemBorer: '#172B3A',
    bphWbph: '#C34D4D',
    paddyBug: '#25845A',
};

function applyNpssChartDefaults() {
    if (typeof window.Chart === 'undefined') return;
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#A2B1AA' : '#68756F';
    const titleColor = isDark ? '#EDF3F0' : '#202B28';
    const gridColor = isDark ? 'rgba(38, 53, 48, 0.9)' : 'rgba(225, 232, 227, 0.9)';

    const d = window.Chart.defaults;
    d.font.family = "'Inter', system-ui, -apple-system, sans-serif";
    d.font.size = 12;
    d.color = textColor;
    d.borderColor = gridColor;

    if (d.elements?.bar) {
        d.elements.bar.borderRadius = 6;
        d.elements.bar.borderSkipped = false;
    }
    if (d.elements?.line) {
        d.elements.line.tension = 0.35;
        d.elements.line.borderWidth = 2.2;
    }
    if (d.elements?.point) {
        d.elements.point.radius = 3;
        d.elements.point.hoverRadius = 5;
        d.elements.point.borderWidth = 2;
    }
    if (d.plugins?.legend?.labels) {
        d.plugins.legend.labels.usePointStyle = true;
        d.plugins.legend.labels.pointStyle = 'circle';
        d.plugins.legend.labels.boxWidth = 8;
        d.plugins.legend.labels.boxHeight = 8;
        d.plugins.legend.labels.padding = 16;
        d.plugins.legend.labels.color = textColor;
    }
    if (d.plugins?.title) {
        d.plugins.title.color = titleColor;
        d.plugins.title.font = { family: "'Inter', sans-serif", size: 14, weight: '700' };
    }
    if (d.plugins?.tooltip) {
        d.plugins.tooltip.backgroundColor = 'rgba(15, 23, 42, 0.94)';
        d.plugins.tooltip.titleColor = '#f8fafc';
        d.plugins.tooltip.bodyColor = '#e2e8f0';
        d.plugins.tooltip.borderColor = 'rgba(148, 163, 184, 0.2)';
        d.plugins.tooltip.borderWidth = 1;
        d.plugins.tooltip.cornerRadius = 10;
        d.plugins.tooltip.padding = 12;
        d.plugins.tooltip.usePointStyle = true;
        d.plugins.tooltip.boxPadding = 6;
    }
    if (d.scale?.grid) {
        d.scale.grid.color = gridColor;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    applyNpssChartDefaults();

    const chartThemeObserver = new MutationObserver(() => {
        applyNpssChartDefaults();
        if (typeof window.Chart !== 'undefined' && window.Chart.instances) {
            Object.values(window.Chart.instances).forEach((instance) => {
                if (instance && typeof instance.update === 'function') {
                    const isDark = document.documentElement.classList.contains('dark');
                    const textColor = isDark ? '#A2B1AA' : '#68756F';
                    const gridColor = isDark ? 'rgba(38, 53, 48, 0.9)' : 'rgba(225, 232, 227, 0.9)';
                    if (instance.options?.scales) {
                        Object.values(instance.options.scales).forEach((scale) => {
                            if (scale.ticks) scale.ticks.color = textColor;
                            if (scale.title) scale.title.color = textColor;
                            if (scale.grid) scale.grid.color = gridColor;
                        });
                    }
                    if (instance.options?.plugins?.legend?.labels) {
                        instance.options.plugins.legend.labels.color = textColor;
                    }
                    instance.update('none');
                }
            });
        }
    });
    chartThemeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});
