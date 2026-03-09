<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('audit-pro.ui.title', 'Activity & Audit Logs') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ap-primary:    #4f46e5;
            --ap-primary-dark: #3730a3;
            --ap-dark:       #0f172a;
            --ap-card:       #1e293b;
            --ap-border:     #334155;
            --ap-text:       #e2e8f0;
            --ap-muted:      #94a3b8;
            --ap-success:    #10b981;
            --ap-danger:     #ef4444;
            --ap-warning:    #f59e0b;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--ap-dark);
            color: var(--ap-text);
            min-height: 100vh;
        }

        /* ---- Sidebar ---- */
        .ap-sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--ap-card);
            border-right: 1px solid var(--ap-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }

        .ap-brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid var(--ap-border);
        }

        .ap-brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--ap-primary), #818cf8);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            color: #fff;
            flex-shrink: 0;
        }

        .ap-brand-name {
            font-weight: 700;
            font-size: .95rem;
            color: var(--ap-text);
            line-height: 1.2;
        }

        .ap-brand-sub { font-size: 0.7rem; color: var(--ap-muted); }

        .ap-nav { padding: 1rem 0.75rem; flex: 1; }

        .ap-nav-link {
            display: flex; align-items: center; gap: 0.6rem;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            color: var(--ap-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }

        .ap-nav-link:hover,
        .ap-nav-link.active {
            background: rgba(79, 70, 229, 0.15);
            color: var(--ap-text);
        }

        .ap-nav-link.active { color: #818cf8; }

        /* ---- Main content ---- */
        .ap-main {
            margin-left: 240px;
            padding: 2rem;
            min-height: 100vh;
        }

        /* ---- Page header ---- */
        .ap-page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
            margin-bottom: 2rem;
        }

        .ap-page-title {
            font-size: 1.5rem; font-weight: 700;
            background: linear-gradient(135deg, #e2e8f0, #818cf8);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ---- Cards ---- */
        .ap-card {
            background: var(--ap-card);
            border: 1px solid var(--ap-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .ap-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--ap-border);
            display: flex; align-items: center; gap: 0.5rem;
        }

        /* ---- Stat cards ---- */
        .ap-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }

        .ap-stat {
            background: var(--ap-card);
            border: 1px solid var(--ap-border);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex; align-items: center; gap: 1rem;
            transition: border-color 0.2s;
        }

        .ap-stat:hover { border-color: var(--ap-primary); }

        .ap-stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }

        .ap-stat-value { font-size: 1.5rem; font-weight: 700; line-height: 1; }
        .ap-stat-label { font-size: 0.75rem; color: var(--ap-muted); margin-top: 3px; }

        /* ---- Filters ---- */
        .ap-filters { padding: 1.25rem; background: var(--ap-card); border: 1px solid var(--ap-border); border-radius: 12px; margin-bottom: 1.5rem; }

        .ap-filters .form-control,
        .ap-filters .form-select {
            background: var(--ap-dark);
            border-color: var(--ap-border);
            color: var(--ap-text);
            font-size: 0.875rem;
        }

        .ap-filters .form-control:focus,
        .ap-filters .form-select:focus {
            border-color: var(--ap-primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            background: var(--ap-dark);
            color: var(--ap-text);
        }

        .ap-filters .form-control::placeholder { color: var(--ap-muted); }
        .ap-filters .form-select option { background: var(--ap-dark); }

        /* ---- Table ---- */
        .ap-table-wrap { overflow-x: auto; }

        .ap-table {
            width: 100%; border-collapse: collapse;
            font-size: 0.875rem;
        }

        .ap-table thead th {
            background: rgba(15, 23, 42, 0.6);
            padding: 0.75rem 1rem;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--ap-muted);
            border-bottom: 1px solid var(--ap-border);
            white-space: nowrap;
        }

        .ap-table tbody tr {
            border-bottom: 1px solid rgba(51, 65, 85, 0.4);
            transition: background 0.1s;
        }

        .ap-table tbody tr:hover { background: rgba(79, 70, 229, 0.05); }

        .ap-table tbody td { padding: 0.85rem 1rem; vertical-align: middle; }

        /* ---- Badges ---- */
        .ap-badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px; border-radius: 99px;
            font-size: 0.7rem; font-weight: 600; letter-spacing: 0.04em;
        }

        .ap-badge.created  { background: rgba(16,185,129,.15); color: #34d399; border: 1px solid rgba(16,185,129,.3); }
        .ap-badge.updated  { background: rgba(79,70,229,.15);  color: #818cf8; border: 1px solid rgba(79,70,229,.3); }
        .ap-badge.deleted  { background: rgba(239,68,68,.15);  color: #f87171; border: 1px solid rgba(239,68,68,.3); }
        .ap-badge.restored { background: rgba(245,158,11,.15); color: #fbbf24; border: 1px solid rgba(245,158,11,.3); }

        /* ---- Avatar ---- */
        .ap-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, var(--ap-primary), #818cf8);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.7rem; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }

        /* ---- Action button ---- */
        .ap-btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.45rem 1rem; border-radius: 8px; font-size: 0.8rem;
            font-weight: 500; cursor: pointer; transition: all 0.15s;
            border: none; text-decoration: none;
        }

        .ap-btn-primary { background: var(--ap-primary); color: #fff; }
        .ap-btn-primary:hover { background: var(--ap-primary-dark); color: #fff; }
        .ap-btn-outline { background: transparent; border: 1px solid var(--ap-border); color: var(--ap-muted); }
        .ap-btn-outline:hover { border-color: var(--ap-primary); color: var(--ap-text); }
        .ap-btn-success { background: rgba(16,185,129,.15); color: #34d399; border: 1px solid rgba(16,185,129,.3); }
        .ap-btn-success:hover { background: rgba(16,185,129,.25); color: #34d399; }
        .ap-btn-icon { width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 7px; background: transparent; border: 1px solid var(--ap-border); color: var(--ap-muted); cursor: pointer; transition: all .15s; }
        .ap-btn-icon:hover { border-color: var(--ap-primary); color: var(--ap-text); }

        /* ---- Pagination ---- */
        .ap-pagination .pagination { margin: 0; }
        .ap-pagination .page-item .page-link { background: var(--ap-dark); border-color: var(--ap-border); color: var(--ap-muted); font-size: 0.8rem; }
        .ap-pagination .page-item.active .page-link { background: var(--ap-primary); border-color: var(--ap-primary); color: #fff; }
        .ap-pagination .page-item .page-link:hover { background: var(--ap-card); color: var(--ap-text); }

        /* ---- Modal ---- */
        .ap-modal .modal-content { background: var(--ap-card); border: 1px solid var(--ap-border); color: var(--ap-text); border-radius: 14px; }
        .ap-modal .modal-header { border-bottom: 1px solid var(--ap-border); padding: 1.25rem 1.5rem; }
        .ap-modal .modal-footer { border-top: 1px solid var(--ap-border); padding: 1rem 1.5rem; }
        .ap-modal .btn-close { filter: invert(1); }

        /* ---- Diff ---- */
        .diff-panel { border-radius: 8px; overflow: hidden; }
        .diff-panel .diff-header { padding: 0.5rem 0.75rem; font-size: 0.7rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
        .diff-panel .diff-body { padding: 0.75rem; background: var(--ap-dark); font-size: 0.8rem; font-family: 'Courier New', monospace; white-space: pre-wrap; word-break: break-all; min-height: 60px; border-radius: 0 0 8px 8px; max-height: 320px; overflow-y: auto; }
        .diff-old .diff-header { background: rgba(239,68,68,.15); color: #f87171; }
        .diff-new .diff-header { background: rgba(16,185,129,.15); color: #34d399; }

        /* ---- Empty state ---- */
        .ap-empty { padding: 4rem 2rem; text-align: center; }
        .ap-empty-icon { font-size: 3rem; color: var(--ap-border); margin-bottom: 1rem; }

        /* ---- Scrollbar ---- */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--ap-dark); }
        ::-webkit-scrollbar-thumb { background: var(--ap-border); border-radius: 3px; }

        @media (max-width: 768px) {
            .ap-sidebar { transform: translateX(-100%); }
            .ap-main { margin-left: 0; padding: 1rem; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="ap-sidebar">
        <div class="ap-brand">
            <div class="ap-brand-icon"><i class="bi bi-shield-check"></i></div>
            <div>
                <div class="ap-brand-name">{{ config('audit-pro.ui.brand', 'AuditPro') }}</div>
                <div class="ap-brand-sub">Activity Logs</div>
            </div>
        </div>

        <nav class="ap-nav">
            <a href="{{ route('audit-pro.index') }}" class="ap-nav-link {{ request()->routeIs('audit-pro.index') ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i> Activity Logs
            </a>
        </nav>

        <div style="padding: 1rem 1.25rem; border-top: 1px solid var(--ap-border);">
            <div style="font-size: 0.72rem; color: var(--ap-muted);">Logged in as</div>
            <div style="font-size: 0.82rem; font-weight: 500; margin-top: 2px;">{{ auth()->user()?->name ?? 'Guest' }}</div>
        </div>
    </aside>

    <!-- Main content -->
    <main class="ap-main">
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
