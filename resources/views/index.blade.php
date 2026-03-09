@extends('audit-pro::layouts.app')

@section('content')

{{-- ---- Page Header ---- --}}
<div class="ap-page-header">
    <div>
        <div class="ap-page-title"><i class="bi bi-shield-check me-2" style="font-size:1.3rem; -webkit-text-fill-color: #818cf8;"></i>Activity & Audit Logs</div>
        <p class="mt-1 mb-0" style="color: var(--ap-muted); font-size: 0.875rem;">Track every change across your application in real time.</p>
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <a href="{{ route('audit-pro.export') . '?' . http_build_query(request()->all()) }}"
           class="ap-btn ap-btn-success">
            <i class="bi bi-download"></i> Export CSV
        </a>
    </div>
</div>

{{-- ---- Stat Cards ---- --}}
<div class="ap-stats">
    @php
        $totalLogs    = \Codersandip\AuditPro\Models\ActivityLog::count();
        $todayLogs    = \Codersandip\AuditPro\Models\ActivityLog::whereDate('created_at', today())->count();
        $createdCount = \Codersandip\AuditPro\Models\ActivityLog::where('event', 'created')->count();
        $updatedCount = \Codersandip\AuditPro\Models\ActivityLog::where('event', 'updated')->count();
        $deletedCount = \Codersandip\AuditPro\Models\ActivityLog::where('event', 'deleted')->count();
    @endphp

    <div class="ap-stat">
        <div class="ap-stat-icon" style="background: rgba(79,70,229,.15); color: #818cf8;">
            <i class="bi bi-journal-text"></i>
        </div>
        <div>
            <div class="ap-stat-value">{{ number_format($totalLogs) }}</div>
            <div class="ap-stat-label">Total Logs</div>
        </div>
    </div>

    <div class="ap-stat">
        <div class="ap-stat-icon" style="background: rgba(16,185,129,.15); color: #34d399;">
            <i class="bi bi-plus-circle"></i>
        </div>
        <div>
            <div class="ap-stat-value">{{ number_format($createdCount) }}</div>
            <div class="ap-stat-label">Created</div>
        </div>
    </div>

    <div class="ap-stat">
        <div class="ap-stat-icon" style="background: rgba(99,102,241,.15); color: #a5b4fc;">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <div class="ap-stat-value">{{ number_format($updatedCount) }}</div>
            <div class="ap-stat-label">Updated</div>
        </div>
    </div>

    <div class="ap-stat">
        <div class="ap-stat-icon" style="background: rgba(239,68,68,.15); color: #f87171;">
            <i class="bi bi-trash3"></i>
        </div>
        <div>
            <div class="ap-stat-value">{{ number_format($deletedCount) }}</div>
            <div class="ap-stat-label">Deleted</div>
        </div>
    </div>

    <div class="ap-stat">
        <div class="ap-stat-icon" style="background: rgba(245,158,11,.15); color: #fbbf24;">
            <i class="bi bi-calendar-day"></i>
        </div>
        <div>
            <div class="ap-stat-value">{{ number_format($todayLogs) }}</div>
            <div class="ap-stat-label">Today</div>
        </div>
    </div>
</div>

{{-- ---- Filters ---- --}}
<form method="GET" action="{{ route('audit-pro.index') }}" id="filterForm">
<div class="ap-filters mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-3">
            <label class="form-label" style="font-size:.75rem; color:var(--ap-muted); margin-bottom:4px;">Search</label>
            <div class="input-group">
                <span class="input-group-text" style="background:var(--ap-dark); border-color:var(--ap-border); color:var(--ap-muted);">
                    <i class="bi bi-search" style="font-size:.8rem;"></i>
                </span>
                <input type="text" name="search" class="form-control" placeholder="Description, user, IP…"
                       value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" style="font-size:.75rem; color:var(--ap-muted); margin-bottom:4px;">Model</label>
            <select name="model" class="form-select">
                <option value="">All Models</option>
                @foreach($models as $model)
                    <option value="{{ $model }}" {{ request('model') === $model ? 'selected' : '' }}>
                        {{ class_basename($model) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" style="font-size:.75rem; color:var(--ap-muted); margin-bottom:4px;">Event</label>
            <select name="event" class="form-select">
                <option value="">All Events</option>
                @foreach($events as $event)
                    <option value="{{ $event }}" {{ request('event') === $event ? 'selected' : '' }}>
                        {{ ucfirst($event) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" style="font-size:.75rem; color:var(--ap-muted); margin-bottom:4px;">User</label>
            <select name="user_id" class="form-select">
                <option value="">All Users</option>
                @foreach($users as $user)
                    <option value="{{ $user->causer_id }}" {{ request('user_id') == $user->causer_id ? 'selected' : '' }}>
                        {{ $user->causer_name ?? $user->causer_email ?? '#'.$user->causer_id }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-1">
            <label class="form-label" style="font-size:.75rem; color:var(--ap-muted); margin-bottom:4px;">From</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>

        <div class="col-6 col-md-1">
            <label class="form-label" style="font-size:.75rem; color:var(--ap-muted); margin-bottom:4px;">To</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>

        <div class="col-12 col-md-1 d-flex gap-2">
            <button type="submit" class="ap-btn ap-btn-primary w-100 justify-content-center">
                <i class="bi bi-funnel-fill"></i>
            </button>
            <a href="{{ route('audit-pro.index') }}" class="ap-btn ap-btn-outline justify-content-center" style="min-width:36px;">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </div>
</div>
</form>

{{-- ---- Logs Table ---- --}}
<div class="ap-card">
    <div class="ap-card-header">
        <i class="bi bi-table" style="color: var(--ap-primary);"></i>
        <span style="font-weight: 600; font-size: .9rem;">Audit Logs</span>
        <span class="ms-auto" style="font-size:.78rem; color:var(--ap-muted);">
            {{ $logs->total() }} records
        </span>
    </div>

    <div class="ap-table-wrap">
        @if($logs->isEmpty())
            <div class="ap-empty">
                <div class="ap-empty-icon"><i class="bi bi-journal-x"></i></div>
                <h6 style="color:var(--ap-muted);">No logs found</h6>
                <p style="color:var(--ap-muted); font-size:.85rem;">Try adjusting your filters.</p>
            </div>
        @else
        <table class="ap-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Model</th>
                    <th>Description</th>
                    <th>User</th>
                    <th>IP / Device</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td style="color:var(--ap-muted); font-size:.78rem;">{{ $log->id }}</td>

                    <td>
                        <span class="ap-badge {{ $log->event }}">
                            <i class="bi bi-circle-fill" style="font-size:.45rem;"></i>
                            {{ strtoupper($log->event) }}
                        </span>
                    </td>

                    <td>
                        <div style="font-weight:500; font-size:.82rem;">{{ $log->subject_class_name }}</div>
                        @if($log->subject_label)
                            <div style="color:var(--ap-muted); font-size:.75rem;">{{ Str::limit($log->subject_label, 25) }}</div>
                        @endif
                        <div style="color:var(--ap-border); font-size:.7rem;">#{{ $log->subject_id }}</div>
                    </td>

                    <td style="max-width:220px;">
                        <div style="font-size:.83rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $log->description }}
                        </div>
                        @if($log->changed_fields)
                            <div style="color:var(--ap-muted); font-size:.72rem; margin-top:2px;">
                                Changed: {{ implode(', ', array_slice($log->changed_fields, 0, 3)) }}
                                {{ count($log->changed_fields) > 3 ? '+' . (count($log->changed_fields) - 3) . ' more' : '' }}
                            </div>
                        @endif
                    </td>

                    <td>
                        @if($log->causer_id)
                        <div class="d-flex align-items-center gap-2">
                            <div class="ap-avatar">{{ strtoupper(substr($log->causer_name ?? 'U', 0, 1)) }}</div>
                            <div>
                                <div style="font-size:.82rem; font-weight:500;">{{ $log->causer_name ?? '—' }}</div>
                                <div style="font-size:.72rem; color:var(--ap-muted);">{{ $log->causer_email }}</div>
                            </div>
                        </div>
                        @else
                        <span style="color:var(--ap-muted); font-size:.8rem;"><i class="bi bi-robot"></i> System</span>
                        @endif
                    </td>

                    <td>
                        <div style="font-size:.8rem;">{{ $log->ip_address ?? '—' }}</div>
                        @if($log->device)
                        <div style="color:var(--ap-muted); font-size:.72rem;">
                            <i class="bi bi-{{ $log->device === 'mobile' ? 'phone' : ($log->device === 'tablet' ? 'tablet' : 'laptop') }}"></i>
                            {{ ucfirst($log->device) }}
                            @if($log->browser) • {{ $log->browser }} @endif
                        </div>
                        @endif
                    </td>

                    <td style="white-space:nowrap;">
                        <div style="font-size:.82rem;">{{ $log->created_at?->format(config('audit-pro.ui.date_format', 'd M Y, H:i')) }}</div>
                        <div style="font-size:.72rem; color:var(--ap-muted);">{{ $log->created_at?->diffForHumans() }}</div>
                    </td>

                    <td>
                        <button class="ap-btn-icon" data-bs-toggle="modal" data-bs-target="#detailModal"
                                data-log-id="{{ $log->id }}"
                                data-url="{{ route('audit-pro.show', $log) }}"
                                title="View detail">
                            <i class="bi bi-eye" style="font-size:.85rem;"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    @if($logs->hasPages())
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2"
         style="padding: 1rem 1.25rem; border-top: 1px solid var(--ap-border);">
        <span style="font-size:.78rem; color:var(--ap-muted);">
            Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ number_format($logs->total()) }}
        </span>
        <div class="ap-pagination">
            {{ $logs->links() }}
        </div>
    </div>
    @endif
</div>

{{-- ---- Detail Modal ---- --}}
<div class="modal fade ap-modal" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2" id="detailModalLabel">
                    <i class="bi bi-file-earmark-text" style="color:var(--ap-primary);"></i>
                    Log Detail
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailModalBody">
                <div class="text-center py-4" style="color:var(--ap-muted);">
                    <div class="spinner-border spinner-border-sm mb-2" role="status"></div>
                    <div style="font-size:.85rem;">Loading…</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="ap-btn ap-btn-outline" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('detailModal');

    modal.addEventListener('show.bs.modal', function (event) {
        const btn    = event.relatedTarget;
        const url    = btn.dataset.url;
        const body   = document.getElementById('detailModalBody');

        body.innerHTML = `<div class="text-center py-4" style="color:var(--ap-muted);">
            <div class="spinner-border spinner-border-sm mb-2" role="status"></div>
            <div style="font-size:.85rem;">Loading…</div>
        </div>`;

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.text())
            .then(html => { body.innerHTML = html; })
            .catch(() => { body.innerHTML = '<div class="text-danger p-3">Failed to load details.</div>'; });
    });
});
</script>
@endpush
