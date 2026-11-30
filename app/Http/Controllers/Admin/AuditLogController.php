<?php

// [Anggota 4] Audit log aktivitas staff — khusus Admin

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = StaffAuditLog::with('user')
            ->when($request->action, fn ($q, $action) => $q->where('action', 'like', $action.'%'))
            ->when($request->user_id, fn ($q, $id) => $q->where('user_id', $id))
            ->when($request->from, fn ($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($request->to, fn ($q, $to) => $q->whereDate('created_at', '<=', $to))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit.index', [
            'logs' => $logs,
            'staffs' => User::whereIn('role', ['staff', 'admin'])->orderBy('name')->get(),
        ]);
    }
}
