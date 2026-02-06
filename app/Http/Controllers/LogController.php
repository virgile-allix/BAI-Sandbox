<?php

namespace App\Http\Controllers;

class LogController extends Controller
{
    public function index()
    {
        $path = storage_path('logs/laravel.log');

        $lines = [];
        if (file_exists($path)) {
            $content = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $lines = array_reverse(array_slice($content, -200));
        }

        return view('logs.index', compact('lines'));
    }
}
