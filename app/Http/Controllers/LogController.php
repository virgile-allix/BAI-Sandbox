<?php

namespace App\Http\Controllers;

class LogController extends Controller
{
    public function index()
    {
        $path = storage_path('logs/security.log');

        $logs = [];
        if (file_exists($path)) {
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach (array_reverse($lines) as $line) {
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\].*?\.(\w+): (.+?) (\{.*\})\s*$/', $line, $m)) {
                    $data = json_decode($m[4], true) ?? [];
                    $logs[] = [
                        'date' => $m[1],
                        'level' => $m[2],
                        'message' => $m[3],
                        'email' => $data['email'] ?? '-',
                        'ip' => $data['ip'] ?? '-',
                    ];
                }
            }
        }

        return view('logs.index', compact('logs'));
    }
}
