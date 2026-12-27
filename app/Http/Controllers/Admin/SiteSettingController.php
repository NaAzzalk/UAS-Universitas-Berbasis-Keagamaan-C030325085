<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    use HandlesPublicUploads;

    public function edit(): View
    {
        $setting = SiteSetting::current() ?? new SiteSetting();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $setting = SiteSetting::current() ?? new SiteSetting();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storePublicFile($request->file('logo'), 'settings', $setting->logo);
        }

        $setting->fill($data)->save();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan identitas situs berhasil diperbarui.');
    }
}
