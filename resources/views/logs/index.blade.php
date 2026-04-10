@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Journaux de sécurité</h1>
            <div class="flex items-center space-x-3">
                <span class="text-sm text-gray-500">{{ count($logs) }} log(s) sécurité &bull; {{ $actionLogs->count() }} action(s)</span>
                <form action="{{ route('logs.purge') }}" method="POST"
                      onsubmit="return confirm('Supprimer tous les logs de plus de 30 jours ?')">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                        Purger (&gt; 30 jours)
                    </button>
                </form>
            </div>
        </div>

        @if(session('status'))
            <div class="p-2 bg-green-100 border rounded text-sm">{{ session('status') }}</div>
        @endif

        {{-- Filtres --}}
        <form method="GET" action="{{ route('logs.index') }}"
              class="bg-white p-4 rounded shadow flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Date (AAAA-MM-JJ)</label>
                <input type="date" name="date" value="{{ $date }}"
                       class="border rounded px-3 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Mot-clé</label>
                <input type="text" name="keyword" value="{{ $keyword }}"
                       placeholder="email, action, IP..."
                       class="border rounded px-3 py-1.5 text-sm w-56">
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                        class="px-4 py-1.5 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                    Filtrer
                </button>
                <a href="{{ route('logs.index') }}"
                   class="px-4 py-1.5 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">
                    Réinitialiser
                </a>
            </div>
        </form>

        {{-- Logs de sécurité (fichier) --}}
        <div>
            <h2 class="text-lg font-semibold mb-2">Logs de connexion (security.log)</h2>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                    <tr class="bg-gray-800 text-white text-left">
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Niveau</th>
                        <th class="px-4 py-3 font-medium">Action</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">IP</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $log['date'] }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($log['level'] === 'WARNING')
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">WARNING</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">{{ $log['level'] }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $log['message'] }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $log['email'] }}</td>
                            <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ $log['ip'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucun log de sécurité.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Logs d'actions (base de données) --}}
        <div>
            <h2 class="text-lg font-semibold mb-2">Logs d'actions (base de données)</h2>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                    <tr class="bg-gray-700 text-white text-left">
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Utilisateur</th>
                        <th class="px-4 py-3 font-medium">Action</th>
                        <th class="px-4 py-3 font-medium">Ressource (idée / commentaire)</th>
                        <th class="px-4 py-3 font-medium">IP</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($actionLogs as $al)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                                {{ $al->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $al->user?->email ?? '—' }}
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $al->action }}</td>
                            <td class="px-4 py-3 text-gray-500 text-xs font-mono">
                                @if($al->idea_id)
                                    Idée #{{ $al->idea_id }}
                                @endif
                                @if($al->comment_id)
                                    / Commentaire #{{ $al->comment_id }}
                                @endif
                                @if(!$al->idea_id && !$al->comment_id)
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-500 font-mono text-xs">
                                {{ $al->ip_address ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucun log d'action.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection
