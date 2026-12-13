<?php

namespace App\Charts;

use App\Models\Province;
use App\Models\RiceSeason;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class ChartProvince
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build($pestData): \ArielMejiaDev\LarapexCharts\BarChart
    {
        $pestNames = array_keys($pestData['pests']);
        $pestCodes = array_values($pestData['pests']);
        $season = RiceSeason::find($pestData['season']);
        $province = Province::find($pestData['province']);
        $pestNamess = collect($pestNames)->map(function ($item) {
            return match ($item) {
                'thrips' => 'Thrips',
                'gallMidge' => 'Gall Midge',
                'leaffolder' => 'Leaffolder',
                'yellowStemBorer' => 'Yellow Stem Borer',
                'bphWbph' => 'BPH / WBPH',
                'paddyBug' => 'Paddy Bug',
                default => $item,
            };
        })->toArray();

        $seasonName = $season?->name ?? 'Unknown Season';
        $provinceName = $province?->name ?? 'Unknown';

        return $this->chart->barChart()
            ->setTitle($seasonName . ' — ' . $provinceName . ' Province')
            ->setSubtitle('Provincial pest damage risk codes')
            ->addData('Risk Code', $pestCodes)
            ->setXAxis($pestNamess)
            ->setColors(['#15803D'])
            ->setFontFamily('Inter, sans-serif')
            ->setGrid('#cbd5e1', 0.25)
            ->setDataLabels(false)
            ->setToolbar(true)
            ->setHeight(400);
    }
}
