@extends('admin.layouts.app')

@section('title', 'Nouvelle notification push')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="flex items-center mb-8">
        <a href="{{ route('admin.push-notifications.index') }}"
           class="mr-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mr-4">
            <i class="fas fa-bell text-purple-600 dark:text-purple-400 text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Nouvelle notification</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Envoi immédiat ou programmé</p>
        </div>
    </div>

    <form action="{{ route('admin.push-notifications.store') }}" method="POST" id="notifForm">
        @csrf

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">

            {{-- Aperçu téléphone --}}
            <div class="bg-gray-900 px-6 py-5 flex items-start space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fas fa-flag text-white text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="text-xs text-gray-400 font-medium uppercase tracking-wider">Président FAT</span>
                        <span class="text-xs text-gray-500">à l'instant</span>
                    </div>
                    <p id="preview_title" class="text-sm font-semibold text-white leading-tight">Titre de la notification</p>
                    <p id="preview_body"  class="text-sm text-gray-300 mt-0.5 leading-snug">Corps du message...</p>
                </div>
            </div>

            <div class="p-6 space-y-6">

                {{-- Titre --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Titre <span class="text-red-500">*</span>
                        <span class="text-gray-400 font-normal text-xs ml-1" id="title_count">0/200</span>
                    </label>
                    <input type="text" id="title" name="title" maxlength="200"
                           value="{{ old('title') }}"
                           placeholder="Ex: Nouveau discours du Président"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-white text-sm"
                           oninput="document.getElementById('preview_title').textContent=this.value||'Titre de la notification';document.getElementById('title_count').textContent=this.value.length+'/200'">
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Corps --}}
                <div>
                    <label for="body" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Message <span class="text-red-500">*</span>
                        <span class="text-gray-400 font-normal text-xs ml-1" id="body_count">0/1000</span>
                    </label>
                    <textarea id="body" name="body" rows="4" maxlength="1000"
                              placeholder="Rédigez votre message ici..."
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-white text-sm resize-none"
                              oninput="document.getElementById('preview_body').textContent=this.value||'Corps du message...';document.getElementById('body_count').textContent=this.value.length+'/1000'">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Segmentation --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                        Segment cible <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($topics as $key => $label)
                        <label class="relative flex items-center p-3 border-2 rounded-lg cursor-pointer transition topic-option
                                      {{ old('topic', 'all') === $key
                                         ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/30'
                                         : 'border-gray-200 dark:border-gray-600 hover:border-purple-300 dark:hover:border-purple-700' }}">
                            <input type="radio" name="topic" value="{{ $key }}"
                                   class="sr-only"
                                   {{ old('topic', 'all') === $key ? 'checked' : '' }}
                                   onchange="selectTopic(this)">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-800 flex items-center justify-center flex-shrink-0">
                                    @php
                                        $icons = ['all'=>'users','news'=>'newspaper','speeches'=>'microphone','quotes'=>'quote-right','videos'=>'video','gallery'=>'images','acts'=>'gavel'];
                                    @endphp
                                    <i class="fas fa-{{ $icons[$key] ?? 'bell' }} text-purple-600 dark:text-purple-400 text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</span>
                            </div>
                            @if($key === 'all')
                            <span class="ml-auto text-xs bg-purple-100 dark:bg-purple-800 text-purple-700 dark:text-purple-300 px-2 py-0.5 rounded-full">Tous</span>
                            @endif
                        </label>
                        @endforeach
                    </div>
                    @error('topic')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Envoi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                        Quand envoyer ? <span class="text-red-500">*</span>
                    </label>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border-2 rounded-lg cursor-pointer transition
                                      {{ old('send_option', 'now') === 'now' ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/30' : 'border-gray-200 dark:border-gray-600 hover:border-purple-300' }}">
                            <input type="radio" name="send_option" value="now"
                                   {{ old('send_option', 'now') === 'now' ? 'checked' : '' }}
                                   onchange="toggleScheduled(false)"
                                   class="sr-only">
                            <i class="fas fa-paper-plane text-purple-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Envoyer maintenant</p>
                                <p class="text-xs text-gray-500">La notification sera envoyée immédiatement</p>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border-2 rounded-lg cursor-pointer transition
                                      {{ old('send_option') === 'scheduled' ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/30' : 'border-gray-200 dark:border-gray-600 hover:border-purple-300' }}">
                            <input type="radio" name="send_option" value="scheduled"
                                   {{ old('send_option') === 'scheduled' ? 'checked' : '' }}
                                   onchange="toggleScheduled(true)"
                                   class="sr-only">
                            <i class="fas fa-calendar-alt text-purple-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Programmer</p>
                                <p class="text-xs text-gray-500">Choisissez une date et heure d'envoi</p>
                            </div>
                        </label>
                    </div>
                    @error('send_option')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Date programmée --}}
                <div id="scheduled_section" class="{{ old('send_option') === 'scheduled' ? '' : 'hidden' }}">
                    <label for="scheduled_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Date et heure d'envoi <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="scheduled_at" name="scheduled_at"
                           value="{{ old('scheduled_at') }}"
                           min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-white text-sm">
                    @error('scheduled_at')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.push-notifications.index') }}"
               class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Annuler
            </a>
            <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg transition flex items-center space-x-2">
                <i class="fas fa-paper-plane" id="submit_icon"></i>
                <span id="submit_label">Envoyer maintenant</span>
            </button>
        </div>
    </form>
</div>

<script>
    function selectTopic(radio) {
        document.querySelectorAll('.topic-option').forEach(el => {
            el.classList.remove('border-purple-500', 'bg-purple-50', 'dark:bg-purple-900/30');
            el.classList.add('border-gray-200', 'dark:border-gray-600');
        });
        const label = radio.closest('label');
        label.classList.add('border-purple-500', 'bg-purple-50', 'dark:bg-purple-900/30');
        label.classList.remove('border-gray-200', 'dark:border-gray-600');
    }

    function toggleScheduled(show) {
        document.getElementById('scheduled_section').classList.toggle('hidden', !show);
        document.getElementById('submit_icon').className = show ? 'fas fa-calendar-check' : 'fas fa-paper-plane';
        document.getElementById('submit_label').textContent = show ? 'Programmer l\'envoi' : 'Envoyer maintenant';

        // Also update the send option labels styling
        document.querySelectorAll('input[name="send_option"]').forEach(input => {
            const lbl = input.closest('label');
            if (input.checked) {
                lbl.classList.add('border-purple-500', 'bg-purple-50', 'dark:bg-purple-900/30');
                lbl.classList.remove('border-gray-200');
            } else {
                lbl.classList.remove('border-purple-500', 'bg-purple-50', 'dark:bg-purple-900/30');
                lbl.classList.add('border-gray-200');
            }
        });
    }

    // Init
    if (document.querySelector('input[name="send_option"][value="scheduled"]').checked) {
        toggleScheduled(true);
    }
</script>
@endsection
