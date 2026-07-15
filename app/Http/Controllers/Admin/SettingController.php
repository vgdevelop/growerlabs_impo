<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['settings' => SiteSetting::orderBy('group')->orderBy('key')->get()->groupBy('group')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['array'],
            'settings.*' => ['nullable', 'string', 'max:20000'],
        ]);
        $submitted = $request->input('settings', []);
        foreach (SiteSetting::all() as $setting) {
            $value = $setting->type === 'boolean'
                ? (array_key_exists($setting->key, $submitted) ? '1' : '0')
                : ($validated['settings'][$setting->key] ?? null);
            $setting->update(['value' => $value]);
        }
        return back()->with('success', 'Información corporativa actualizada.');
    }
}
