<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Show the site settings edit form.
     */
    public function edit(): View
    {
        $settings = Setting::allCached();

        return view('admin.settings.edit', compact('settings'));
    }

    /**
     * Update the site settings.
     */
    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $definitions = config('settings.keys', []);

        $oldLogo = Setting::where('key', 'logo_image')->value('value');
        $newLogoPath = null;
        $deleteOldLogo = false;

        // Handle logo file upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = 'logo_'.time().'_'.uniqid().'.'.$extension;
            $newLogoPath = $file->storeAs('logos', $filename, 'public');
            $deleteOldLogo = ! empty($oldLogo);
        } elseif ($request->boolean('remove_logo')) {
            $newLogoPath = null;
            $deleteOldLogo = ! empty($oldLogo);
        }

        // Save each registered setting
        foreach ($definitions as $key => $def) {
            if ($key === 'logo_image') {
                if ($request->hasFile('logo')) {
                    Setting::updateOrCreate(['key' => 'logo_image'], ['value' => $newLogoPath]);
                } elseif ($request->boolean('remove_logo')) {
                    Setting::updateOrCreate(['key' => 'logo_image'], ['value' => null]);
                }

                continue;
            }

            if (array_key_exists($key, $validated)) {
                $value = $validated[$key];
                // Keep string or null as provided
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        // Delete old logo file only after successful save
        if ($deleteOldLogo && $oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        Setting::clearCache();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Site settings updated successfully.');
    }
}
