<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $date    = $request->input('date', '');

        // Logs de sécurité depuis le fichier security.log
        $path = storage_path('logs/security.log');
        $logs = [];

        if (file_exists($path)) {
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach (array_reverse($lines) as $line) {
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\].*?\.(\w+): (.+?) (\{.*\})\s*$/', $line, $m)) {
                    $data = json_decode($m[4], true) ?? [];
                    $entry = [
                        'date'    => $m[1],
                        'level'   => $m[2],
                        'message' => $m[3],
                        'email'   => $data['email'] ?? '-',
                        'ip'      => $data['ip'] ?? '-',
                    ];

                    // Filtre par date
                    if ($date && !str_starts_with($entry['date'], $date)) {
                        continue;
                    }

                    // Filtre par mot-clé
                    if ($keyword) {
                        $haystack = strtolower($entry['date'] . ' ' . $entry['message'] . ' ' . $entry['email'] . ' ' . $entry['ip']);
                        if (!str_contains($haystack, strtolower($keyword))) {
                            continue;
                        }
                    }

                    $logs[] = $entry;
                }
            }
        }

        // Logs d'actions depuis la base de données
        $actionLogsQuery = ActionLog::with('user')->latest();

        if ($date) {
            $actionLogsQuery->whereDate('created_at', $date);
        }

        if ($keyword) {
            $actionLogsQuery->where(function ($q) use ($keyword) {
                $q->where('action', 'like', '%' . $keyword . '%')
                  ->orWhereHas('user', fn($u) => $u->where('email', 'like', '%' . $keyword . '%'));
            });
        }

        $actionLogs = $actionLogsQuery->get();

        return view('logs.index', compact('logs', 'actionLogs', 'keyword', 'date'));
    }

    public function purge()
    {
        $cutoff = now()->subDays(30);

        // Purge du fichier security.log : on garde les lignes < 30 jours
        $path = storage_path('logs/security.log');
        if (file_exists($path)) {
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $kept = array_filter($lines, function ($line) use ($cutoff) {
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]/', $line, $m)) {
                    return Carbon::parse($m[1])->isAfter($cutoff);
                }
                return true;
            });
            file_put_contents($path, implode("\n", $kept) . (count($kept) ? "\n" : ''));
        }

        // Purge de la table action_logs
        ActionLog::where('created_at', '<', $cutoff)->delete();

        return redirect()->route('logs.index')->with('status', 'Logs de plus de 30 jours supprimés.');
    }
}
