<?php

namespace App\Services;

use App\Repositories\Interfaces\SettingRepositoryInterface;

class SettingService
{
    public function __construct(
        protected SettingRepositoryInterface $settingRepository
    ) {}

    /**
     * Get office settings with default fallbacks.
     */
    public function getOfficeSettings(): array
    {
        return [
            'office_latitude' => $this->settingRepository->getValue('office_latitude', '-6.200000'), // Default Jakarta Center
            'office_longitude' => $this->settingRepository->getValue('office_longitude', '106.816666'),
            'office_radius' => $this->settingRepository->getValue('office_radius', '100'), // 100 meters default
        ];
    }

    /**
     * Update office coordinates and radius.
     */
    public function updateOfficeSettings(array $data): void
    {
        if (isset($data['office_latitude'])) {
            $this->settingRepository->set('office_latitude', $data['office_latitude']);
        }
        if (isset($data['office_longitude'])) {
            $this->settingRepository->set('office_longitude', $data['office_longitude']);
        }
        if (isset($data['office_radius'])) {
            $this->settingRepository->set('office_radius', $data['office_radius']);
        }
    }
}
