<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CommanderHistory;

class CommanderHistoryController extends Controller
{
    public function __invoke()
    {
        return view('site.profile.commanders', [
            'histories' => CommanderHistory::where('is_active', true)->orderByDesc('tahun_mulai')->orderByDesc('id')->paginate(12),
        ]);
    }
}
