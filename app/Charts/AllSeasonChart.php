<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;

class AllSeasonChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build($pestData): \ArielMejiaDev\LarapexCharts\BarChart
    {
        $chart = $this->chart->barChart()
            ->setTitle($pestData['location'] . ' — Seasonal Comparison')
            ->setSubtitle('Average pest damage risk codes across cropping seasons')
            ->setXAxis($pestData['pestNames'])
            ->setGrid('#cbd5e1', 0.25)
            ->setFontFamily('Inter, sans-serif')
            ->setColors([
                '#15803D', // Forest Emerald
                '#0369A1', // Calm Navy-Blue
                '#D97706', // Muted Amber
                '#DC2626', // Refined Crimson
                '#0F766E', // Deep Teal
                '#475569', // Slate Charcoal
            ])
            ->setDataLabels(false)
            ->setToolbar(true)
            ->setHeight(420);

        foreach ($pestData['data'] as $data) {
            $chart->addData(
                $data['seasonName'],
                $data['pestCodes']
            );
        }

        return $chart;
    }
}
