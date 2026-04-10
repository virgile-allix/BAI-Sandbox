@extends('layouts.app')

@section('content')

    <div class="max-w-4xl mx-auto space-y-8">

        {{-- Message de statut --}}
        @if(session('status'))
            <div class="p-2 bg-green-100 border rounded">
                {{ session('status') }}
            </div>
        @endif

        {{-- Carte idée --}}
        <div class="p-4 bg-white border rounded">

            <h1 class="text-2xl font-bold">{{ $idea->title }}</h1>

            <p class="text-gray-600 text-sm">
                Par {{ $idea->user?->name ?? 'Inconnu' }}
                &bull; {{ $idea->created_at->toDayDateTimeString() }}
            </p>

            <p class="text-sm text-gray-600">
                Application : {{ $idea->application ?? 'N/A' }}
            </p>

            <div class="mt-4 text-sm">
                {!! nl2br(e($idea->description)) !!}
            </div>

            {{-- Boutons Edit / Delete visibles uniquement pour l'auteur ou admin --}}
            @can('update', $idea)
            <div class="mt-4 flex space-x-3">
                <a href="{{ route('ideas.edit', $idea) }}"
                   class="text-blue-600">Modifier</a>

                <form action="{{ route('ideas.destroy', $idea) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Supprimer</button>
                </form>
            </div>
            @endcan

        </div>

        {{-- Ajouter un commentaire --}}
        <div class="p-4 bg-white border rounded">
            <h2 class="text-xl font-semibold mb-2">Ajouter un commentaire</h2>

            <form action="{{ route('comments.store', $idea) }}" method="POST">
                @csrf

                <textarea name="description"
                          rows="3"
                          class="w-full border rounded p-2 @error('description') border-red-500 @enderror"
                          placeholder="Votre commentaire..."></textarea>

                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                <button class="mt-2 px-4 py-2 bg-blue-600 text-white rounded">
                    Publier
                </button>
            </form>
        </div>

        {{-- Liste des commentaires --}}
        <div class="p-4 bg-white border rounded">
            <h2 class="text-xl font-semibold mb-2">Commentaires</h2>

            @forelse($idea->comments as $comment)

                <div class="border-b py-2">

                    <p class="text-sm text-gray-600">
                        {{ $comment->user?->name ?? 'Inconnu' }}
                        &bull; {{ $comment->created_at->diffForHumans() }}
                    </p>

                    <div class="mt-1 text-sm">
                        {!! nl2br(e($comment->description)) !!}
                    </div>

                    <div class="flex space-x-3 mt-1">

                        @can('update', $comment)
                        <a href="{{ route('comments.edit', [$idea, $comment]) }}"
                           class="text-xs text-blue-600">Modifier</a>
                        @endcan

                        @can('delete', $comment)
                        <form action="{{ route('comments.destroy', [$idea, $comment]) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs text-red-600">Supprimer</button>
                        </form>
                        @endcan

                    </div>

                </div>

            @empty
                <p class="text-gray-500">Aucun commentaire pour l'instant.</p>
            @endforelse

        </div>

    </div>

@endsection
