@extends('layouts.app')

@section('content')

    <div class="max-w-4xl mx-auto space-y-4">

        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Idées</h1>

            <a href="{{ route('ideas.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded">
                Nouvelle idée
            </a>
        </div>

        {{-- Message de statut --}}
        @if(session('status'))
            <div class="p-2 bg-green-100 border rounded">
                {{ session('status') }}
            </div>
        @endif

        {{-- Liste des idées --}}
        @forelse($ideas as $idea)
            <div class="p-4 bg-white border rounded">

                <h2 class="text-lg font-semibold">
                    <a href="{{ route('ideas.show', $idea) }}">
                        {{ $idea->title }}
                    </a>
                </h2>

                <p class="text-sm text-gray-600">
                    Par {{ $idea->user?->name ?? 'Inconnu' }}
                    &bull; {{ $idea->created_at->diffForHumans() }}
                </p>

                <div class="mt-2 text-sm text-gray-700">
                    {{ \Illuminate\Support\Str::limit($idea->description, 200) }}
                </div>
            </div>

        @empty
            <p>Aucune idée pour l'instant.</p>
        @endforelse

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $ideas->links() }}
        </div>

    </div>

@endsection
