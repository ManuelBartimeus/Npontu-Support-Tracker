<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        // Admin only — enforced in route middleware
        $logs = AuditLog::with('user:id,name,email')
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('audit-logs.index', compact('logs'));
    }
}
