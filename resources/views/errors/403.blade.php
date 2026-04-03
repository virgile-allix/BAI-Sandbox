@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto text-center py-20">
    <h1 class="text-6xl font-bold text-red-500 mb-4">403</h1>
    <p class="text-xl text-gray-700 mb-6">Acc&#232;s interdit. Vous n'avez pas les droits pour effectuer cette action.</p>
    <a href="{{ route('ideas.index') }}" class="text-blue-600 hover:underline">Retour &#224; l'accueil</a>
</div>
@endsection
