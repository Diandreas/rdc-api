<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function index()
    {
        $ticker = AppSetting::get('ticker', [
            'enabled'          => true,
            'text'             => '',
            'speed'            => 60,
            'background_color' => '#003f7f',
            'text_color'       => '#ffffff',
        ]);

        return view('admin.app-settings.index', compact('ticker'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'ticker_enabled'          => 'boolean',
            'ticker_text'             => 'required|string|max:500',
            'ticker_speed'            => 'required|integer|min:10|max:300',
            'ticker_background_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'ticker_text_color'       => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        AppSetting::set('ticker', [
            'enabled'          => $request->boolean('ticker_enabled'),
            'text'             => $validated['ticker_text'],
            'speed'            => (int) $validated['ticker_speed'],
            'background_color' => $validated['ticker_background_color'],
            'text_color'       => $validated['ticker_text_color'],
        ]);

        return redirect()->route('admin.app-settings.index')
            ->with('success', 'Configuration du bandeau mise à jour avec succès.');
    }
}
