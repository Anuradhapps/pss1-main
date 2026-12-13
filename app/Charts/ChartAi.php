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
            '#15803D', // Forest Emerald
            '#0369A1', // Calm Navy-Blue
            '#D97706', // Muted Amber
            '#DC2626', // Refined Crimson
            '#0F766E', // Deep Teal
            '#475569', // Slate Charcoal
            '#65A30D', // Leaf Lime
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
            ->setGrid('#cbd5e1', 0.25)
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
