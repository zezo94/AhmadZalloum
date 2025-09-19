<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    /**
     * List live logs with filters.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);

        $q       = (string) $request->query('q', '');
        $action  = (string) $request->query('action', '');
        $method  = (string) $request->query('method', '');
        $status  = $request->query('status');
        $isApi   = $request->query('is_api');
        $userId  = $request->query('user_id');

        $logs = ActivityLog::query()
            ->when($q, function ($qry) use ($q) {
                $qry->where(function ($w) use ($q) {
                    $w->where('path', 'like', "%{$q}%")
                        ->orWhere('message', 'like', "%{$q}%")
                        ->orWhere('route_name', 'like', "%{$q}%");
                });
            })
            ->when($action !== '', fn($qry) => $qry->where('action', $action))
            ->when($method !== '', fn($qry) => $qry->where('method', strtoupper($method)))
            ->when($status !== null && $status !== '', fn($qry) => $qry->where('status', (int) $status))
            ->when($isApi !== null && $isApi !== '', fn($qry) => $qry->where('is_api', (bool) $isApi))
            ->when($userId, fn($qry) => $qry->where('user_id', (int) $userId))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('logs.index', compact('logs', 'q', 'action', 'method', 'status', 'isApi', 'userId'));
    }

    /**
     * Show single live log.
     */
    public function show(ActivityLog $log)
    {
        $this->authorize('view', $log);
        return view('logs.show', compact('log'));
    }

    /**
     * Soft-delete (archive) a single live log.
     */
    public function archiveOne(ActivityLog $log)
    {
        $this->authorize('archive', $log);
        $log->delete();

        return back()->with('success', 'Log archived.');
    }

    /**
     * Archived logs.
     */
    public function archived(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);

        $logs = ActivityLog::onlyTrashed()
            ->latest('deleted_at')
            ->paginate(20)
            ->withQueryString();

        return view('logs.archived', compact('logs'));
    }

    /**
     * Restore a single archived log.
     */
    public function restore($id)
    {
        $log = ActivityLog::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $log);

        $log->restore();

        return redirect()->route('logs.archived')
            ->with('success', 'Log restored successfully.');
    }

    /**
     * Permanently delete a single archived log.
     */
    public function force($id)
    {
        $log = ActivityLog::onlyTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $log);

        $log->forceDelete();

        return redirect()->route('logs.archived')
            ->with('success', 'Log permanently deleted.');
    }

    /**
     * Archive logs older than N days (bulk).
     */
    public function archiveOlder(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);

        $days   = max(1, (int) $request->input('days', 30));
        $before = Carbon::now()->subDays($days);

        $count = ActivityLog::whereNull('deleted_at')
            ->where('created_at', '<', $before)
            ->delete();

        return back()->with('success', "Archived {$count} logs older than {$days} days.");
    }

    /**
     * Bulk archive selected IDs.
     */
    public function bulkArchive(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);

        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        if (!$ids) {
            return back()->with('info', 'No logs selected.');
        }

        $count = ActivityLog::whereIn('id', $ids)->delete();

        return back()->with('success', "Archived {$count} selected logs.");
    }
}
