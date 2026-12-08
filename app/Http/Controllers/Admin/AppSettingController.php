<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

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

        $homeImagePath = AppSetting::get('home_image_path');
        $homeImageUrl = $homeImagePath ? Storage::disk('public')->url($homeImagePath) : null;

        return view('admin.app-settings.index', compact('ticker', 'homeImageUrl'));
    }

    public function update(Request $request)
    {
        if ($request->input('section') === 'home_image') {
            $request->validate([
                'home_image' => 'nullable|required_without:remove_home_image|image|mimes:jpg,jpeg,png,webp|max:5120',
                'remove_home_image' => 'sometimes|accepted',
            ]);

            $path = null;
            if (!$request->boolean('remove_home_image')) {
                $path = $request->file('home_image')->store('home', 'public');
                if (!$path) {
                    throw ValidationException::withMessages([
                        'home_image' => 'Impossible de sauvegarder cette image. Réessayez.',
                    ]);
                }
            }
            // Keep previous files available for clients with cached home data.
            AppSetting::set('home_image_path', $path ?? '');

            return redirect()->route('admin.app-settings.index')
                ->with('success', 'Image d’accueil mise à jour avec succès.');
        }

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
