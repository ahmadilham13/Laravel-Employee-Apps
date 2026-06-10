<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Create a new SettingController instance.
     */
    public function __construct(
        protected SettingService $settingService
    ) {}

    /**
     * Show the office settings edit form.
     */
    public function edit(): View
    {
        $settings = $this->settingService->getOfficeSettings();

        return view('admin.settings.edit', compact('settings'));
    }

    /**
     * Update the office settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'office_latitude' => ['required', 'numeric', 'between:-90,90'],
            'office_longitude' => ['required', 'numeric', 'between:-180,180'],
            'office_radius' => ['required', 'integer', 'min:5'],
        ]);

        $this->settingService->updateOfficeSettings($validated);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Office settings updated successfully.');
    }
}
