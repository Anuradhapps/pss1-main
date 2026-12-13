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

// Unified NPSS Chart.js Design System
window.NPSS_CHART_PALETTE = [
    '#15803D', // Forest Emerald
    '#0369A1', // Calm Navy-Blue
    '#D97706', // Muted Amber
    '#DC2626', // Refined Crimson
    '#0F766E', // Deep Teal
    '#475569', // Slate Charcoal
    '#65A30D', // Leaf Lime
    '#0284C7', // Sky Blue
];

window.NPSS_PEST_COLORS = {
    thrips: '#0F766E',
    gallMidge: '#D97706',
    leaffolder: '#15803D',
    yellowStemBorer: '#0369A1',
    bphWbph: '#DC2626',
    paddyBug: '#475569',
};

function applyNpssChartDefaults() {
    if (typeof window.Chart === 'undefined') return;
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#cbd5e1' : '#475569';
    const titleColor = isDark ? '#f8fafc' : '#0f172a';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.22)';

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
                    const textColor = isDark ? '#cbd5e1' : '#475569';
                    const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.22)';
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
