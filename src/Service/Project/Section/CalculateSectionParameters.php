<?php

namespace App\Service\Project\Section;

use App\Model\Project\{SectionParameters, SelectedCable};

class CalculateSectionParameters
{
    /**
     * @param SelectedCable[] $selectedCables
     */
    public function __invoke(
        float $extension,
        array $selectedCables
    ): SectionParameters {
        $extensionFactor = $extension / 100 + 1;
        $maxDiameter = PHP_INT_MIN;
        $unitsOfCableWithMaxDiameter = 0;
        $totalCables = 0;
        $totalDiameter = 0;
        $totalWeight = 0;
        $totalSection = 0;
        foreach ($selectedCables as $selectedCable) {
            $extendedUnits = $selectedCable->units * $extensionFactor;
            if ($selectedCable->cable->getDiameter() > $maxDiameter) {
                $maxDiameter = $selectedCable->cable->getDiameter();
                $unitsOfCableWithMaxDiameter = $extendedUnits;
            }
            $totalDiameter += $selectedCable->cable->getDiameter() * $extendedUnits;
            $totalCables += $extendedUnits;
            $totalWeight += $selectedCable->cable->getWeight() * $extendedUnits;
            $totalSection += ($selectedCable->cable->getDiameter() ** 2) * $extendedUnits;
        }
        $averageDiameter = ($totalDiameter + 3 * ($unitsOfCableWithMaxDiameter * $maxDiameter)) / ($totalCables + 3 * $unitsOfCableWithMaxDiameter);

        return new SectionParameters(
            $maxDiameter,
            $unitsOfCableWithMaxDiameter,
            $totalCables,
            $totalDiameter,
            $averageDiameter,
            $totalWeight,
            $totalSection
        );
    }
}
