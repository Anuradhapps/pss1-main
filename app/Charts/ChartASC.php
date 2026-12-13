<?php

namespace App\Charts;

use App\Models\As_center;
use App\Models\RiceSeason;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class ChartASC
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
        $as_center = As_center::find($pestData['as_center']);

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
        $ascName = $as_center?->name ?? 'Unknown';

        return $this->chart->barChart()
            ->setTitle($seasonName . ' — ' . $ascName . ' ASC')
            ->setSubtitle('Agrarian Service Center pest damage risk codes')
            ->addData('Risk Code', $pestCodes)
            ->setXAxis($pestNamess)
            ->setColors(['#176B50'])
            ->setFontFamily('Inter, sans-serif')
            ->setGrid('#E1E8E3', 0.25)
            ->setDataLabels(false)
            ->setToolbar(true)
            ->setHeight(400);
    }
}
