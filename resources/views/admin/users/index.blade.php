@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Gestion des comptes</h1>
        <span class="text-sm text-gray-500">{{ $users->total() }} utilisateur(s)</span>
    </div>

    @if(session('status'))
        <div class="p-2 bg-green-100 border rounded text-sm">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="p-2 bg-red-100 border rounded text-sm text-red-700">
            @foreach($errors->all() as $err) {{ $err }} @endforeach
        </div>
    @endif

    {{-- Recherche --}}
    <form method="GET" action="{{ route('admin.users.index') }}"
          class="bg-white p-4 rounded shadow flex gap-3 items-end">
        <div class="flex-1">
            <label class="block text-xs font-medium text-gray-600 mb-1">Rechercher</label>
            <input type="text" name="keyword" value="{{ $keyword }}"
                   placeholder="Nom ou email..."
                   class="w-full border rounded px-3 py-1.5 text-sm">
        </div>
        <button type="submit"
                class="px-4 py-1.5 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
            Rechercher
        </button>
        @if($keyword)
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-1.5 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">
            Réinitialiser
        </a>
        @endif
    </form>

    {{-- Tableau des utilisateurs --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead>
            <tr class="bg-gray-800 text-white text-left">
                <th class="px-4 py-3 font-medium">Utilisateur</th>
                <th class="px-4 py-3 font-medium">Email</th>
                <th class="px-4 py-3 font-medium text-center">Rôle</th>
                <th class="px-4 py-3 font-medium text-center">Idées</th>
                <th class="px-4 py-3 font-medium text-center">Commentaires</th>
                <th class="px-4 py-3 font-medium">Inscrit le</th>
                <th class="px-4 py-3 font-medium">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
            @forelse($users as $user)
                <tr class="hover:bg-gray-50 {{ $user->id === auth()->id() ? 'bg-blue-50' : '' }}">

                    <td class="px-4 py-3 font-medium">
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                            <span class="ml-1 text-xs text-blue-500">(vous)</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>

                    <td class="px-4 py-3 text-center">
                        @if($user->is_admin)
                            <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-700">
                                ADMIN
                            </span>
                        @else
                            <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                USER
                            </span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-center text-gray-700">{{ $user->ideas_count }}</td>
                    <td class="px-4 py-3 text-center text-gray-700">{{ $user->comments_count }}</td>

                    <td class="px-4 py-3 text-gray-500 text-xs">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">

                            {{-- Promouvoir / Rétrograder --}}
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="px-2 py-1 text-xs rounded
                                            {{ $user->is_admin
                                                ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200'
                                                : 'bg-purple-100 text-purple-700 hover:bg-purple-200' }}"
                                        title="{{ $user->is_admin ? 'Rétrograder en USER' : 'Promouvoir en ADMIN' }}">
                                    {{ $user->is_admin ? 'Rétrograder' : 'Promouvoir' }}
                                </button>
                            </form>

                            {{-- Supprimer le compte --}}
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Supprimer le compte de {{ addslashes($user->name) }} et tout son contenu ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-2 py-1 text-xs rounded bg-red-100 text-red-700 hover:bg-red-200">
                                    Supprimer
                                </button>
                            </form>
                            @else
                                <span class="text-xs text-gray-400 italic">—</span>
                            @endif

                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                        Aucun utilisateur trouvé.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div>{{ $users->appends(['keyword' => $keyword])->links() }}</div>

</div>

@endsection
