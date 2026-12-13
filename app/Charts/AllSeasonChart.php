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
            ->setGrid('#E1E8E3', 0.25)
            ->setFontFamily('Inter, sans-serif')
            ->setColors([
                '#176B50', // Forest Emerald
                '#3478A5', // Calm Navy-Blue
                '#B87922', // Muted Amber
                '#C34D4D', // Refined Crimson
                '#172B3A', // Deep Teal
                '#68756F', // Slate Charcoal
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
