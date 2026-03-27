<?php

namespace App\Services;

class SolarCalculatorService
{
    /**
     * Calculate solar parameters.
     *
     * @param array $selectedDevices
     * @param int $hours
     * @return array
     */
    public function calculate(array $selectedDevices, int $hours): array
    {
        $totalLoad = 0;
        foreach ($selectedDevices as $device) {
            $totalLoad += ($device['watt'] * $device['qty']);
        }

        $dailyConsumption = $totalLoad * $hours;
        $recommendedInverter = ceil($totalLoad / 1000);
        $solarPanels = ceil($dailyConsumption / 400);
        $battery = ceil($dailyConsumption / 200);
        $estimatedCost = $dailyConsumption * 180;

        return [
            'total_load' => $totalLoad,
            'daily_consumption' => $dailyConsumption,
            'recommended_inverter' => $recommendedInverter . ' kVA',
            'solar_panels' => $solarPanels,
            'battery' => $battery,
            'estimated_cost' => $estimatedCost,
            'currency_symbol' => '₦',
        ];
    }
}
