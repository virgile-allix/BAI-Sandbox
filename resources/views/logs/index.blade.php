@extends('layouts.app')

@section('content')

    <div class="max-w-5xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Security Logs</h1>
            <span class="text-sm text-gray-500">{{ count($logs) }} enregistrement(s)</span>
        </div>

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
                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucun log de securite.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
