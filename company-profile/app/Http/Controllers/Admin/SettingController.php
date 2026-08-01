<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Services\ActivityLogger;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'setting' => SettingService::get(),
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $setting = SettingService::get();
        $data = $request->safe()->except(['logo', 'favicon', 'greeting_image']);

        $data['logo_url'] = SettingService::replaceImage($setting, 'logo_url', $request->file('logo'));
        $data['favicon_url'] = SettingService::replaceImage($setting, 'favicon_url', $request->file('favicon'));
        $data['greeting_image'] = SettingService::replaceImage($setting, 'greeting_image', $request->file('greeting_image'));

        $data['updated_by'] = auth()->id();
        $setting->update($data);

        SettingService::refresh();

        ActivityLogger::log('settings_updated', 'settings', 'Pengaturan website diperbarui');

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
