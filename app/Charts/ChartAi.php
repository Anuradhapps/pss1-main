<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use Exception;

class ChartAi
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build($collector): \ArielMejiaDev\LarapexCharts\BarChart
    {
        // Get pest names across all entries (excluding 'Number_Of_Tillers')
        $pestNames = $collector->commonDataCollect
            ->flatMap(fn ($entry) => $entry->pestDataCollect)
            ->where('pest_name', '!=', 'Number_Of_Tillers')
            ->pluck('pest_name')
            ->map(function ($name) {
                return match ($name) {
                    'BPH+WBPH' => 'BPH / WBPH',
                    'Gall Midge' => 'Gall Midge',
                    'Leaffolder' => 'Leaf Folder',
                    'Yellow Stem Borer' => 'Yellow Stem Borer',
                    default => $name,
                };
            })
            ->unique()
            ->values()
            ->toArray();

        $colorPalette = [
            '#176B50', // Forest Emerald
            '#3478A5', // Calm Navy-Blue
            '#B87922', // Muted Amber
            '#C34D4D', // Refined Crimson
            '#172B3A', // Deep Teal
            '#68756F', // Slate Charcoal
            '#25845A', // Leaf Lime
            '#0284C7', // Sky Blue
        ];

        $provinceName = $collector->getProvince?->name ?? 'N/A';
        $districtName = $collector->getDistrict?->name ?? 'N/A';
        $ascName = $collector->getAsCenter?->name ?? 'N/A';
        $aiRangeName = $collector->getAiRange?->name ?? 'N/A';
        $seasonName = $collector->riceSeason?->name ?? 'N/A';

        $chart = $this->chart->barChart()
            ->setTitle("Pest Infestation Levels")
            ->setSubtitle(
                "{$provinceName} / {$districtName} / {$ascName} / {$aiRangeName} ({$seasonName})"
            )
            ->setXAxis($pestNames)
            ->setColors($colorPalette)
            ->setFontFamily('Inter, sans-serif')
            ->setGrid('#E1E8E3', 0.25)
            ->setDataLabels(false)
            ->setToolbar(true)
            ->setHeight(420);

        // Prepare data: each dataset is one date (c_date)
        foreach ($collector->commonDataCollect as $dataEntry) {
            $label = $dataEntry->c_date;
            $pestCodes = [];

            foreach ($pestNames as $pest) {
                $pestRaw = $this->normalizePestName($pest);
                $code = $dataEntry->pestDataCollect
                    ->where('pest_name', $pestRaw)
                    ->first()
                    ->code ?? 0;

                $pestCodes[] = $code;
            }

            $chart->addData($label, $pestCodes);
        }

        return $chart;
    }

    private function normalizePestName($name)
    {
        return match ($name) {
            'BPH / WBPH', 'Brown Planthopper / WBPH' => 'BPH+WBPH',
            'Leaf Folder' => 'Leaffolder',
            'YSB' => 'Yellow Stem Borer',
            default => $name,
        };
    }
}
