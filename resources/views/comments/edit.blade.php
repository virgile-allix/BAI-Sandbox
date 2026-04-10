@extends('layouts.app')

@section('content')

    <div class="max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold mb-4">Modifier le commentaire</h1>

        <form action="{{ route('comments.update', [$idea, $comment]) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium">Commentaire</label>
                <textarea name="description" rows="5"
                          class="w-full border rounded p-2 @error('description') border-red-500 @enderror">{{ old('description', $comment->description) }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Enregistrer
                </button>
                <a href="{{ route('ideas.show', $idea) }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded">
                    Annuler
                </a>
            </div>
        </form>

    </div>

@endsection
