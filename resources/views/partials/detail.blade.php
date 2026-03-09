{{--
    Detail Modal partial – loaded via AJAX when a user clicks the eye icon.
    $activityLog is an instance of \Codersandip\AuditPro\Models\ActivityLog
--}}

@php
    $dateFormat = config('audit-pro.ui.date_format', 'd M Y, H:i');
@endphp

<div>

    {{-- Meta row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:4px;">Event</div>
            <span class="ap-badge {{ $activityLog->event }}">
                <i class="bi bi-circle-fill" style="font-size:.45rem;"></i>
                {{ strtoupper($activityLog->event) }}
            </span>
        </div>

        <div class="col-6 col-md-3">
            <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:4px;">Model</div>
            <div style="font-size:.85rem; font-weight:600;">{{ $activityLog->subject_class_name }}</div>
            <div style="font-size:.74rem; color:var(--ap-muted);">#{{ $activityLog->subject_id }}</div>
        </div>

        <div class="col-6 col-md-3">
            <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:4px;">Date</div>
            <div style="font-size:.85rem;">{{ $activityLog->created_at?->format($dateFormat) }}</div>
            <div style="font-size:.74rem; color:var(--ap-muted);">{{ $activityLog->created_at?->diffForHumans() }}</div>
        </div>

        <div class="col-6 col-md-3">
            <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:4px;">Log ID</div>
            <div style="font-size:.85rem; font-family:monospace;">#{{ $activityLog->id }}</div>
            @if($activityLog->batch_uuid)
                <div style="font-size:.7rem; color:var(--ap-muted);">Batch: {{ Str::limit($activityLog->batch_uuid, 18) }}</div>
            @endif
        </div>
    </div>

    {{-- Description --}}
    <div class="mb-4">
        <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px;">Description</div>
        <div style="background:var(--ap-dark); border-radius:8px; padding:.75rem 1rem; font-size:.85rem; border:1px solid var(--ap-border);">
            {{ $activityLog->description ?? '—' }}
        </div>
    </div>

    {{-- Before / After Diff --}}
    @if($activityLog->old_values || $activityLog->new_values)
    <div class="mb-4">
        <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:8px;">Changes</div>
        <div class="row g-2">
            <div class="col-6">
                <div class="diff-panel diff-old">
                    <div class="diff-header"><i class="bi bi-dash-circle-fill me-1"></i>Before</div>
                    <div class="diff-body">{{ $activityLog->old_values ? json_encode($activityLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '(none)' }}</div>
                </div>
            </div>
            <div class="col-6">
                <div class="diff-panel diff-new">
                    <div class="diff-header"><i class="bi bi-plus-circle-fill me-1"></i>After</div>
                    <div class="diff-body">{{ $activityLog->new_values ? json_encode($activityLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '(none)' }}</div>
                </div>
            </div>
        </div>
        @if($activityLog->changed_fields)
            <div class="mt-2" style="font-size:.78rem; color:var(--ap-muted);">
                <i class="bi bi-pencil me-1"></i>Changed fields:
                @foreach($activityLog->changed_fields as $field)
                    <span style="background:rgba(79,70,229,.15); color:#a5b4fc; border-radius:4px; padding:1px 6px; margin-left:4px;">{{ $field }}</span>
                @endforeach
            </div>
        @endif
    </div>
    @endif

    {{-- User info --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px;">User</div>
            <div style="background:var(--ap-dark); border-radius:8px; padding:.75rem 1rem; border:1px solid var(--ap-border);">
                @if($activityLog->causer_id)
                    <div class="d-flex align-items-center gap-2">
                        <div class="ap-avatar" style="width:36px;height:36px;font-size:.85rem;">
                            {{ strtoupper(substr($activityLog->causer_name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:.88rem;">{{ $activityLog->causer_name ?? '—' }}</div>
                            <div style="color:var(--ap-muted); font-size:.78rem;">{{ $activityLog->causer_email }}</div>
                            <div style="color:var(--ap-muted); font-size:.72rem;">ID: {{ $activityLog->causer_id }}</div>
                        </div>
                    </div>
                @else
                    <span style="color:var(--ap-muted); font-size:.85rem;"><i class="bi bi-robot me-1"></i>System / Unauthenticated</span>
                @endif
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px;">Request</div>
            <div style="background:var(--ap-dark); border-radius:8px; padding:.75rem 1rem; border:1px solid var(--ap-border); font-size:.82rem;">
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--ap-muted);">IP Address</span>
                    <span>{{ $activityLog->ip_address ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--ap-muted);">Device</span>
                    <span>{{ ucfirst($activityLog->device ?? '—') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--ap-muted);">Browser</span>
                    <span>{{ $activityLog->browser ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--ap-muted);">Platform</span>
                    <span>{{ $activityLog->platform ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--ap-muted);">Method</span>
                    <span style="color:#a5b4fc;">{{ $activityLog->method ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between" style="word-break:break-all; gap:.5rem;">
                    <span style="color:var(--ap-muted); flex-shrink:0;">URL</span>
                    <span style="text-align:right; font-size:.75rem; color:var(--ap-muted);">{{ Str::limit($activityLog->url, 55) ?? '—' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- User Agent --}}
    @if($activityLog->user_agent)
    <div>
        <div style="font-size:.7rem; color:var(--ap-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px;">User Agent</div>
        <div style="background:var(--ap-dark); border-radius:8px; padding:.65rem 1rem; font-size:.75rem; color:var(--ap-muted); word-break:break-all; border:1px solid var(--ap-border);">
            {{ $activityLog->user_agent }}
        </div>
    </div>
    @endif

</div>
