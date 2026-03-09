<?php

namespace Codersandip\AuditPro\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Codersandip\AuditPro\Models\ActivityLog;
use Codersandip\AuditPro\Services\ExportService;

class ActivityLogController extends Controller
{
    public function __construct(protected ExportService $exportService)
    {
    }

    /**
     * Display the logs listing page.
     */
    public function index(Request $request)
    {
        $query = ActivityLog::query()->latest();

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($model = $request->input('model')) {
            $query->where('subject_type', $model);
        }

        if ($event = $request->input('event')) {
            $query->event($event);
        }

        if ($userId = $request->input('user_id')) {
            $query->forCauser((int) $userId);
        }

        $query->dateRange($request->input('date_from'), $request->input('date_to'));

        $perPage = config('audit-pro.ui.per_page', 20);
        $logs    = $query->paginate($perPage)->withQueryString();

        $models = ActivityLog::query()->distinct()->pluck('subject_type')->sort()->values();
        $events = collect(['created', 'updated', 'deleted', 'restored']);

        $users = ActivityLog::query()
            ->whereNotNull('causer_id')
            ->select('causer_id', 'causer_name', 'causer_email')
            ->distinct()
            ->get();

        return view('audit-pro::index', compact('logs', 'models', 'events', 'users'));
    }

    /**
     * Show the detail modal data (AJAX).
     */
    public function show(ActivityLog $activityLog)
    {
        return view('audit-pro::partials.detail', compact('activityLog'));
    }

    /**
     * Export logs as CSV.
     */
    public function export(Request $request)
    {
        $query = ActivityLog::query()->latest();

        if ($model = $request->input('model')) {
            $query->where('subject_type', $model);
        }

        if ($event = $request->input('event')) {
            $query->event($event);
        }

        if ($userId = $request->input('user_id')) {
            $query->forCauser((int) $userId);
        }

        $query->dateRange($request->input('date_from'), $request->input('date_to'));

        $maxRecords = config('audit-pro.export.max_records', 50000);
        $logs       = $query->limit($maxRecords)->get();

        return $this->exportService->toCsv($logs);
    }
}
