<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * [Indeks KAMI 6.10] Tampilan & filter audit log (khusus admin, read-only).
 */
class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'event' => ['nullable', 'string', 'max:40'],
            'role' => ['nullable', 'in:admin,technician,customer,guest'],
            'q' => ['nullable', 'string', 'max:100'],
            'ip' => ['nullable', 'string', 'max:45'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $query = AuditLog::query()->latest('created_at')->latest('id');

        if (! empty($filters['event'])) {
            $query->where('event', $filters['event']);
        }
        if (! empty($filters['role'])) {
            $filters['role'] === 'guest'
                ? $query->whereNull('user_id')
                : $query->where('user_role', $filters['role']);
        }
        if (! empty($filters['q'])) {
            $keyword = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(function ($q) use ($keyword) {
                $q->where('user_name', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhere('auditable_type', 'like', $keyword);
            });
        }
        if (! empty($filters['ip'])) {
            $query->where('ip_address', $filters['ip']);
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return view('admin.audit-logs.index', [
            'logs' => $query->paginate(25)->withQueryString(),
            'eventLabels' => AuditLog::eventLabels(),
        ]);
    }
}
