<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        
        $allTodayQueues = Queue::whereDate('queue_date', $today)->get();

        $currentQueue = $allTodayQueues->firstWhere('status', 'serving');

        $stats = [
            'total' => $allTodayQueues->count(),
            'waiting' => $allTodayQueues->where('status', 'waiting')->count(),
            'serving' => $currentQueue ? 1 : 0,
            'completed' => $allTodayQueues->where('status', 'completed')->count(),
        ];

        $queues = Queue::with('admin')
            ->whereDate('queue_date', $today)
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('admin.dashboard', compact(
            'queues',
            'currentQueue',
            'stats'
        ));
    }

    // fungsi next
    public function next(): RedirectResponse
    {
        $today = now()->toDateString();
        $adminId = Auth::guard('admin')->id();

        return DB::transaction(function () use ($today, $adminId) {
            $currentServing = Queue::whereDate('queue_date', $today)
                ->where('status', 'serving')
                ->lockForUpdate()
                ->first();

            $nextWaiting = Queue::whereDate('queue_date', $today)
                ->where('status', 'waiting')
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$currentServing && !$nextWaiting) {
                return back()->with('warning', 'Tidak ada antrean berikutnya untuk dipanggil.');
            }

            if ($currentServing) {
                $currentServing->update([
                    'status' => 'completed',
                    'admin_id' => $adminId,
                    'completed_at' => now(),
                ]);
            }

            if ($nextWaiting) {
                $nextWaiting->update([
                    'status' => 'serving',
                    'admin_id' => $adminId,
                    'called_at' => now(),
                    'completed_at' => null,
                ]);

                $targetPage = $this->calculatePageForQueue($today, $nextWaiting->id);

                return redirect()
                    ->route('admin.dashboard', ['page' => $targetPage])
                    ->with('success', "Memanggil antrean {$nextWaiting->queue_number}.");
            }

            $targetPage = $this->calculatePageForQueue($today, $currentServing->id);

            return redirect()
                ->route('admin.dashboard', ['page' => $targetPage])
                ->with('success', "Antrean {$currentServing->queue_number} selesai. Semua antrean hari ini telah dilayani.");
        });
    }

    // fungsi prev
    public function previous(): RedirectResponse
    {
        $today = now()->toDateString();
        $adminId = Auth::guard('admin')->id();

        return DB::transaction(function () use ($today, $adminId) {
            $lastCompleted = Queue::whereDate('queue_date', $today)
                ->where('status', 'completed')
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$lastCompleted) {
                return back()->with('warning', 'Tidak ada antrean sebelumnya untuk dikembalikan.');
            }

            $currentServing = Queue::whereDate('queue_date', $today)
                ->where('status', 'serving')
                ->lockForUpdate()
                ->first();

            if ($currentServing) {
                $currentServing->update([
                    'status' => 'waiting',
                    'called_at' => null,
                    'completed_at' => null,
                ]);
            }

            $lastCompleted->update([
                'status' => 'serving',
                'admin_id' => $adminId,
                'called_at' => now(),
                'completed_at' => null,
            ]);

            $targetPage = $this->calculatePageForQueue($today, $lastCompleted->id);

            return redirect()
                ->route('admin.dashboard', ['page' => $targetPage])
                ->with('success', "Kembali memanggil antrean {$lastCompleted->queue_number}.");
        });
    }

    // tambah antri
    public function store(): RedirectResponse
    {
        $today = now()->toDateString();

        return DB::transaction(function () use ($today) {
            $lastQueue = Queue::whereDate('queue_date', $today)
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            $nextNumber = 1;
            if ($lastQueue) {
                $parts = explode('-', $lastQueue->queue_number);
                $lastInt = isset($parts[1]) ? (int) $parts[1] : 0;
                $nextNumber = $lastInt + 1;
            }

            $formattedNumber = 'A-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

            $newQueue = Queue::create([
                'queue_number' => $formattedNumber,
                'queue_date' => $today,
                'status' => 'waiting',
            ]);

            $targetPage = $this->calculatePageForQueue($today, $newQueue->id);

            return redirect()
                ->route('admin.dashboard', ['page' => $targetPage])
                ->with('success', "Nomor antrean {$formattedNumber} berhasil ditambahkan.");
        });
    }

    // total antri 10
    private function calculatePageForQueue(string $date, int $queueId): int
    {
        $position = Queue::whereDate('queue_date', $date)
            ->where('id', '<=', $queueId)
            ->count();

        return max(1, (int) ceil($position / 10));
    }
}