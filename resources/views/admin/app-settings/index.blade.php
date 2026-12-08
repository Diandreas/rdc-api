@extends('admin.layouts.app')

@section('title', 'Paramètres de l\'application')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="flex items-center mb-8">
        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mr-4">
            <i class="fas fa-cog text-blue-600 dark:text-blue-400 text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Paramètres de l'application</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Configurez l’image d’accueil et le bandeau défilant de l’application mobile</p>
        </div>
    </div>

    <form action="{{ route('admin.app-settings.update') }}" method="POST" enctype="multipart/form-data"
          class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 mb-6 space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="home_image">
        <h2 class="font-semibold text-gray-800 dark:text-white">Image d’accueil</h2>
        <p class="text-sm text-gray-500">Cette photo apparaît en haut de l’accueil mobile après actualisation. JPG, PNG ou WebP, 5 Mo maximum. Une photo au format paysage est conseillée.</p>
        @if ($homeImageUrl)
            <img src="{{ $homeImageUrl }}" alt="Image d’accueil actuelle" class="w-full h-48 object-cover object-top rounded-lg">
        @else
            <p class="text-sm text-gray-500">La photo par défaut du président est utilisée.</p>
        @endif
        <label for="home_image" class="block text-sm font-medium dark:text-white">Choisir une nouvelle photo</label>
        <input type="file" name="home_image" id="home_image" accept="image/jpeg,image/png,image/webp" class="block w-full dark:text-white">
        @error('home_image') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        <label class="flex items-center gap-2 text-sm dark:text-white">
            <input type="checkbox" name="remove_home_image" value="1" {{ old('remove_home_image') ? 'checked' : '' }}>
            Revenir à la photo par défaut (prioritaire sur le fichier choisi)
        </label>
        @error('remove_home_image') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Enregistrer l’image</button>
    </form>

    <form action="{{ route('admin.app-settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===================== TICKER ===================== --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-scroll text-blue-600 dark:text-blue-400"></i>
                    <span class="font-semibold text-gray-800 dark:text-white">Bandeau défilant (Ticker)</span>
                </div>
                {{-- Aperçu en direct --}}
                <span class="text-xs text-gray-500 dark:text-gray-400">Aperçu en temps réel ↓</span>
            </div>

            <div class="p-6 space-y-6">

                {{-- Activer/Désactiver --}}
                <div class="flex items-center justify-between">
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Activer le bandeau</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Affiche ou masque le bandeau dans l'app mobile</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="ticker_enabled" value="0">
                        <input type="checkbox" name="ticker_enabled" value="1" id="ticker_enabled"
                               class="sr-only peer"
                               {{ ($ticker['enabled'] ?? true) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                {{-- Texte --}}
                <div>
                    <label for="ticker_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Texte du bandeau <span class="text-red-500">*</span>
                    </label>
                    <textarea id="ticker_text" name="ticker_text" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm"
                              placeholder="Bienvenue sur l'application officielle...">{{ old('ticker_text', $ticker['text'] ?? '') }}</textarea>
                    @error('ticker_text')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Vitesse --}}
                <div>
                    <label for="ticker_speed" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Vitesse de défilement (px/sec)
                    </label>
                    <div class="flex items-center space-x-4">
                        <input type="range" id="ticker_speed_range" min="10" max="300" step="5"
                               value="{{ old('ticker_speed', $ticker['speed'] ?? 60) }}"
                               class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
                               oninput="document.getElementById('ticker_speed').value=this.value">
                        <input type="number" id="ticker_speed" name="ticker_speed" min="10" max="300"
                               value="{{ old('ticker_speed', $ticker['speed'] ?? 60) }}"
                               class="w-20 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm text-center"
                               oninput="document.getElementById('ticker_speed_range').value=this.value">
                        <span class="text-sm text-gray-500 dark:text-gray-400">px/s</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Lent : 20 — Normal : 60 — Rapide : 150</p>
                    @error('ticker_speed')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Couleurs --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="ticker_background_color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Couleur de fond
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="color" id="ticker_bg_picker"
                                   value="{{ old('ticker_background_color', $ticker['background_color'] ?? '#003f7f') }}"
                                   class="h-10 w-12 rounded border border-gray-300 cursor-pointer p-0.5"
                                   oninput="document.getElementById('ticker_background_color').value=this.value;updatePreview()">
                            <input type="text" id="ticker_background_color" name="ticker_background_color"
                                   value="{{ old('ticker_background_color', $ticker['background_color'] ?? '#003f7f') }}"
                                   pattern="^#[0-9a-fA-F]{6}$"
                                   class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm font-mono"
                                   oninput="syncColor('ticker_bg_picker', this.value);updatePreview()">
                        </div>
                        @error('ticker_background_color')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ticker_text_color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Couleur du texte
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="color" id="ticker_txt_picker"
                                   value="{{ old('ticker_text_color', $ticker['text_color'] ?? '#ffffff') }}"
                                   class="h-10 w-12 rounded border border-gray-300 cursor-pointer p-0.5"
                                   oninput="document.getElementById('ticker_text_color').value=this.value;updatePreview()">
                            <input type="text" id="ticker_text_color" name="ticker_text_color"
                                   value="{{ old('ticker_text_color', $ticker['text_color'] ?? '#ffffff') }}"
                                   pattern="^#[0-9a-fA-F]{6}$"
                                   class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm font-mono"
                                   oninput="syncColor('ticker_txt_picker', this.value);updatePreview()">
                        </div>
                        @error('ticker_text_color')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Aperçu --}}
                <div>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aperçu</p>
                    <div id="ticker_preview"
                         class="rounded-lg overflow-hidden flex items-center h-9"
                         style="background-color: {{ $ticker['background_color'] ?? '#003f7f' }}">
                        <span class="px-3 opacity-70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                 stroke="{{ $ticker['text_color'] ?? '#ffffff' }}" id="preview_icon">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                        </span>
                        <div class="w-px h-5 opacity-40" style="background: {{ $ticker['text_color'] ?? '#ffffff' }}" id="preview_sep"></div>
                        <span id="preview_text" class="px-3 text-sm font-medium truncate"
                              style="color: {{ $ticker['text_color'] ?? '#ffffff' }}">
                            {{ $ticker['text'] ?? '' }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.dashboard') }}"
               class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Annuler
            </a>
            <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition flex items-center space-x-2">
                <i class="fas fa-save"></i>
                <span>Enregistrer les modifications</span>
            </button>
        </div>
    </form>
</div>

<script>
    function syncColor(pickerId, hexValue) {
        if (/^#[0-9a-fA-F]{6}$/.test(hexValue)) {
            document.getElementById(pickerId).value = hexValue;
        }
    }

    function updatePreview() {
        const bg  = document.getElementById('ticker_background_color').value;
        const txt = document.getElementById('ticker_text_color').value;
        const text = document.getElementById('ticker_text').value;

        const preview = document.getElementById('ticker_preview');
        const previewText = document.getElementById('preview_text');
        const previewSep = document.getElementById('preview_sep');
        const previewIcon = document.getElementById('preview_icon');

        if (/^#[0-9a-fA-F]{6}$/.test(bg))  preview.style.backgroundColor = bg;
        if (/^#[0-9a-fA-F]{6}$/.test(txt)) {
            previewText.style.color = txt;
            previewSep.style.background = txt;
            previewIcon.style.stroke = txt;
        }
        previewText.textContent = text || '(texte vide)';
    }

    // Sync text changes to preview
    document.getElementById('ticker_text').addEventListener('input', updatePreview);
</script>
@endsection
