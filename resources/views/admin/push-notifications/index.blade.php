@extends('admin.layouts.app')

@section('title', 'Notifications Push')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                <i class="fas fa-bell text-purple-600 dark:text-purple-400 text-lg"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Notifications Push</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Envoyez des notifications à l'application mobile</p>
            </div>
        </div>
        <a href="{{ route('admin.push-notifications.create') }}"
           class="inline-flex items-center px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition">
            <i class="fas fa-plus mr-2"></i>Nouvelle notification
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Envoyées',    'value' => $stats['sent'],      'color' => 'green',  'icon' => 'check-circle'],
            ['label' => 'Programmées', 'value' => $stats['scheduled'], 'color' => 'yellow', 'icon' => 'clock'],
            ['label' => 'Brouillons',  'value' => $stats['draft'],     'color' => 'gray',   'icon' => 'file-alt'],
            ['label' => 'Échouées',    'value' => $stats['failed'],    'color' => 'red',    'icon' => 'times-circle'],
        ] as $stat)
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4 flex items-center space-x-3">
            <div class="w-10 h-10 bg-{{ $stat['color'] }}-100 dark:bg-{{ $stat['color'] }}-900 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-{{ $stat['icon'] }} text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stat['value'] }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Notification</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Segment</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($notifications as $n)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $n->title }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-1">{{ $n->body }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                <i class="fas fa-users mr-1 text-xs"></i>{{ $n->topic_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $colors = ['sent' => 'green', 'scheduled' => 'yellow', 'failed' => 'red', 'draft' => 'gray'];
                                $color = $colors[$n->status] ?? 'gray';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $color }}-100 dark:bg-{{ $color }}-900 text-{{ $color }}-800 dark:text-{{ $color }}-200">
                                {{ $n->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                            @if($n->sent_at)
                                <span title="Envoyée">{{ $n->sent_at->format('d/m/Y H:i') }}</span>
                            @elseif($n->scheduled_at)
                                <span title="Programmée pour">📅 {{ $n->scheduled_at->format('d/m/Y H:i') }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                @if(in_array($n->status, ['draft', 'scheduled', 'failed']))
                                <form method="POST" action="{{ route('admin.push-notifications.send-now', $n) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-medium rounded-lg transition"
                                            onclick="return confirm('Envoyer cette notification maintenant ?')">
                                        <i class="fas fa-paper-plane mr-1"></i>Envoyer
                                    </button>
                                </form>
                                @endif

                                @if($n->status !== 'sent')
                                <form method="POST" action="{{ route('admin.push-notifications.destroy', $n) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 bg-red-100 dark:bg-red-900 hover:bg-red-200 dark:hover:bg-red-800 text-red-700 dark:text-red-300 text-xs font-medium rounded-lg transition"
                                            onclick="return confirm('Supprimer cette notification ?')">
                                        <i class="fas fa-trash mr-1"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-bell-slash text-4xl mb-3"></i>
                                <p class="text-sm">Aucune notification pour le moment</p>
                                <a href="{{ route('admin.push-notifications.create') }}" class="mt-3 text-purple-600 hover:text-purple-700 text-sm font-medium">
                                    Créer la première →
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($notifications->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
