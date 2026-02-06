@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto space-y-6">

        <h1 class="text-2xl font-bold">Logs</h1>

        <div class="bg-gray-900 text-green-400 font-mono text-xs p-4 rounded overflow-auto max-h-[70vh]">
            @forelse($lines as $line)
                <div class="py-0.5">{{ $line }}</div>
            @empty
                <div class="text-gray-500">Aucun log.</div>
            @endforelse
        </div>

    </div>

@endsection
