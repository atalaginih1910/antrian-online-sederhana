<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Antrean Online</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: #0f172a;
            min-height: 100vh;
            font-size: 16px;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .navbar-brand h1 {
            font-size: 22px;
            color: #0f172a;
        }

        .navbar-brand span {
            font-size: 14px;
            color: #64748b;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-info {
            font-size: 15px;
            color: #334155;
            font-weight: 600;
        }

        .btn-logout {
            padding: 10px 18px;
            border: none;
            background-color: #ef4444;
            color: #ffffff;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-logout:hover {
            background-color: #dc2626;
        }

        .container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 32px 40px;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 15px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }

        .alert-warning {
            background-color: #fef9c3;
            border: 1px solid #fde047;
            color: #854d0e;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 28px;
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .stat-card {
            background: #ffffff;
            padding: 24px 28px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            border-left: 5px solid #cbd5e1;
        }

        .stat-card.total {
            border-left-color: #3b82f6;
        }

        .stat-card.serving {
            border-left-color: #10b981;
        }

        .stat-card.waiting {
            border-left-color: #f59e0b;
        }

        .stat-card.completed {
            border-left-color: #64748b;
        }

        .stat-label {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 28px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Current Queue Card */
        .control-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .control-card h2 {
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 20px;
        }

        .current-number-box {
            background-color: #eff6ff;
            border: 2px dashed #93c5fd;
            border-radius: 14px;
            padding: 36px 20px;
            margin-bottom: 24px;
        }

        .current-number {
            font-size: 64px;
            font-weight: 800;
            color: #1d4ed8;
            line-height: 1.1;
        }

        .current-status {
            display: inline-block;
            margin-top: 14px;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            background-color: #dbeafe;
            color: #1e40af;
        }

        .nav-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 16px;
        }

        .btn-prev,
        .btn-next,
        .btn-add {
            width: 100%;
            padding: 15px 18px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-prev {
            background-color: #e2e8f0;
            color: #1e293b;
        }

        .btn-prev:hover {
            background-color: #cbd5e1;
        }

        .btn-next {
            background-color: #2563eb;
            color: #ffffff;
        }

        .btn-next:hover {
            background-color: #1d4ed8;
        }

        .btn-add {
            background-color: #10b981;
            color: #ffffff;
            margin-top: 6px;
        }

        .btn-add:hover {
            background-color: #059669;
        }

        .table-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h2 {
            font-size: 20px;
            color: #0f172a;
        }

        .date-badge {
            font-size: 14px;
            color: #475569;
            background: #f1f5f9;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 500;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        th,
        td {
            text-align: left;
            padding: 15px 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
        }

        tr.row-serving {
            background-color: #eff6ff;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-waiting {
            background-color: #fef3c7;
            color: #b45309;
        }

        .badge-serving {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        .badge-completed {
            background-color: #dcfce7;
            color: #15803d;
        }

        .empty-text {
            text-align: center;
            color: #64748b;
            padding: 32px;
        }

        .pagination-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-info {
            font-size: 14px;
            color: #64748b;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #1e293b;
            transition: background-color 0.2s;
        }

        .page-btn:hover:not(.disabled) {
            background-color: #f1f5f9;
        }

        .page-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
            background-color: #f8fafc;
        }

        .page-indicator {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            padding: 0 8px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="navbar-brand">
            <h1>Dashboard Admin Antrean</h1>
            <span>PT Medika Digital Nusantara</span>
        </div>
        <div class="navbar-actions">
            <span class="admin-info">Halo, {{ auth('admin')->user()->name }}</span>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if (session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-label">Total Antrean Hari Ini</div>
                <div class="stat-value">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card serving">
                <div class="stat-label">Sedang Dilayani</div>
                <div class="stat-value">{{ $currentQueue ? $currentQueue->queue_number : '-' }}</div>
            </div>
            <div class="stat-card waiting">
                <div class="stat-label">Menunggu (Waiting)</div>
                <div class="stat-value">{{ $stats['waiting'] }}</div>
            </div>
            <div class="stat-card completed">
                <div class="stat-label">Selesai (Completed)</div>
                <div class="stat-value">{{ $stats['completed'] }}</div>
            </div>
        </div>

        <div class="main-grid">
            <div class="control-card">
                <h2>Antrean Saat Ini</h2>
                <div class="current-number-box">
                    <div class="current-number">
                        {{ $currentQueue ? $currentQueue->queue_number : '---' }}
                    </div>
                    <div class="current-status">
                        {{ $currentQueue ? 'Sedang Dilayani' : 'Belum Ada Panggilan' }}
                    </div>
                </div>

                <div class="nav-buttons">
                    <form action="{{ route('admin.queues.previous') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-prev">&larr; Previous</button>
                    </form>

                    <form action="{{ route('admin.queues.next') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-next">Next &rarr;</button>
                    </form>
                </div>

                <form action="{{ route('admin.queues.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-add">+ Tambah Antrean Baru</button>
                </form>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <h2>Daftar Seluruh Antrean</h2>
                    <span class="date-badge">{{ now()->translatedFormat('d F Y') }}</span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Antrean</th>
                                <th>Status</th>
                                <th>Dipanggil</th>
                                <th>Selesai</th>
                                <th>Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($queues as $queue)
                            <tr class="{{ $queue->status === 'serving' ? 'row-serving' : '' }}">
                                <td><strong>{{ $queue->queue_number }}</strong></td>
                                <td>
                                    @if ($queue->status === 'serving')
                                    <span class="badge badge-serving">Sedang Dilayani</span>
                                    @elseif ($queue->status === 'waiting')
                                    <span class="badge badge-waiting">Menunggu</span>
                                    @else
                                    <span class="badge badge-completed">Selesai</span>
                                    @endif
                                </td>
                                <td>{{ $queue->called_at ? $queue->called_at->format('H:i:s') : '-' }}</td>
                                <td>{{ $queue->completed_at ? $queue->completed_at->format('H:i:s') : '-' }}</td>
                                <td>{{ $queue->admin ? $queue->admin->name : '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="empty-text">Belum ada data antrean untuk hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($queues->total() > 0)
                <div class="pagination-bar">
                    <div class="pagination-info">
                        Menampilkan {{ $queues->firstItem() }} - {{ $queues->lastItem() }} dari {{ $queues->total() }} antrean
                    </div>

                    @if ($queues->hasPages())
                    <div class="pagination-links">
                        <a href="{{ $queues->previousPageUrl() ?? '#' }}"
                            class="page-btn {{ $queues->onFirstPage() ? 'disabled' : '' }}">
                            &larr; Prev
                        </a>

                        <span class="page-indicator">
                            Hal {{ $queues->currentPage() }} / {{ $queues->lastPage() }}
                        </span>

                        <a href="{{ $queues->nextPageUrl() ?? '#' }}"
                            class="page-btn {{ !$queues->hasMorePages() ? 'disabled' : '' }}">
                            Next &rarr;
                        </a>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

</body>

</html>