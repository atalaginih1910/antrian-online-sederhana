<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Antrean - PT Medika Digital Nusantara</title>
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
            display: flex;
            flex-direction: column;
            font-size: 14px;
            zoom: 0.9;
        }

        .header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .header-title h1 {
            font-size: 19px;
            color: #0f172a;
        }
        .header-title p {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }
        .live-indicator {
            display: flex;
            align-items: center;
            gap: 7px;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .live-dot {
            width: 8px;
            height: 8px;
            background-color: #22c55e;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(1.2); }
            100% { opacity: 1; transform: scale(1); }
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 32px;
            flex: 1;
        }

        .current-section {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 32px 20px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.22);
            margin-bottom: 24px;
        }
        .current-label {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            opacity: 0.9;
            font-weight: 600;
        }
        .current-number {
            font-size: 78px;
            font-weight: 900;
            margin: 10px 0;
            letter-spacing: 2px;
            line-height: 1;
        }
        @media (max-width: 600px) {
            .current-number {
                font-size: 56px;
            }
        }
        .current-badge {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }

        .lists-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 850px) {
            .lists-grid {
                grid-template-columns: 1fr;
            }
        }

        .list-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .list-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 2px solid #f1f5f9;
        }
        .list-card-header h2 {
            font-size: 16px;
            color: #0f172a;
        }
        .count-pill {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .pill-waiting {
            background-color: #fef3c7;
            color: #b45309;
        }
        .pill-completed {
            background-color: #dcfce7;
            color: #15803d;
        }

        .queue-list {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
        }
        .queue-chip {
            padding: 11px 8px;
            border-radius: 8px;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
        }
        .chip-completed {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            text-decoration: line-through;
        }
        .chip-waiting {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
        }
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 22px 10px;
            color: #94a3b8;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="header-title">
            <h1>PT Medika Digital Nusantara</h1>
            <p>Sistem Informasi Antrean Layanan &bull; {{ now()->translatedFormat('d F Y') }}</p>
        </div>
        <div class="live-indicator">
            <span class="live-dot"></span>
            <span>Live Update &bull; Diperbarui <span id="last-updated">{{ $updated_at }}</span></span>
        </div>
    </header>

    <main class="container">
        <section class="current-section">
            <div class="current-label">Nomor Antrean Saat Ini</div>
            <div class="current-number" id="current-queue-number">
                {{ $current ? $current['queue_number'] : '---' }}
            </div>
            <div class="current-badge" id="current-queue-status">
                {{ $current ? 'Sedang Berjalan / Dilayani' : 'Belum Ada Antrean Dipanggil' }}
            </div>
        </section>

        <div class="lists-grid">
            <section class="list-card">
                <div class="list-card-header">
                    <h2>Antrean Selesai</h2>
                    <span class="count-pill pill-completed"><span id="completed-count">{{ count($completed) }}</span> Selesai</span>
                </div>
                <ul class="queue-list" id="completed-list"></ul>
            </section>

            <section class="list-card">
                <div class="list-card-header">
                    <h2>Antrean Berikutnya</h2>
                    <span class="count-pill pill-waiting"><span id="waiting-count">{{ count($waiting) }}</span> Menunggu</span>
                </div>
                <ul class="queue-list" id="waiting-list"></ul>
            </section>
        </div>
    </main>

    <script id="initial-queue-data" type="application/json">{!! json_encode([
        'current' => $current,
        'waiting' => $waiting,
        'completed' => $completed,
        'updated_at' => $updated_at,
    ]) !!}</script>

    <script>
        const apiUrl = "{{ route('api.queues.status') }}";
        let latestData = JSON.parse(document.getElementById('initial-queue-data').textContent);

        function renderQueueList(type) {
            const items = latestData[type] || [];
            const listEl = document.getElementById(`${type}-list`);
            const countEl = document.getElementById(`${type}-count`);

            countEl.textContent = items.length;

            if (items.length === 0) {
                listEl.innerHTML = type === 'waiting'
                    ? '<li class="empty-state">Tidak ada antrean menunggu.</li>'
                    : '<li class="empty-state">Belum ada antrean yang selesai.</li>';
                return;
            }

            const chipClass = type === 'completed' ? 'chip-completed' : 'chip-waiting';

            listEl.innerHTML = items
                .map(item => `<li class="queue-chip ${chipClass}">${item.queue_number}</li>`)
                .join('');
        }

        function renderAll() {
            const currentNumberEl = document.getElementById('current-queue-number');
            const currentStatusEl = document.getElementById('current-queue-status');

            if (latestData.current) {
                currentNumberEl.textContent = latestData.current.queue_number;
                currentStatusEl.textContent = 'Sedang Berjalan / Dilayani';
            } else {
                currentNumberEl.textContent = '---';
                currentStatusEl.textContent = 'Belum Ada Antrean Dipanggil';
            }

            renderQueueList('completed');
            renderQueueList('waiting');

            document.getElementById('last-updated').textContent = latestData.updated_at;
        }

        async function fetchQueueStatus() {
            try {
                const response = await fetch(apiUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) return;

                latestData = await response.json();
                renderAll();
            } catch (error) {
                console.error('Gagal mengambil pembaruan antrean:', error);
            }
        }

        renderAll();
        setInterval(fetchQueueStatus, 2500);
    </script>
</body>
</html>