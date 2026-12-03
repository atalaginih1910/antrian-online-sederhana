<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PublicQueueController extends Controller
{

    public function index(): View
    {
        $data = $this->getQueueData();

        return view('queue.index', $data);
    }

    public function status(): JsonResponse
    {
        return response()->json($this->getQueueData());
    }

    private function getQueueData(): array
    {
        $today = now()->toDateString();

        $queues = Queue::whereDate('queue_date', $today)
            ->orderBy('id', 'asc')
            ->get();

        $currentQueue = $queues->firstWhere('status', 'serving');

        $waitingQueues = $queues->where('status', 'waiting')->values();

        $completedQueues = $queues->where('status', 'completed')
            ->sortByDesc('id')
            ->values();

        return [
            'current' => $currentQueue ? [
                'queue_number' => $currentQueue->queue_number,
                'status' => $currentQueue->status,
                'called_at' => $currentQueue->called_at?->format('H:i:s'),
            ] : null,
            'waiting' => $waitingQueues->map(fn ($q) => [
                'queue_number' => $q->queue_number,
                'status' => $q->status,
            ])->all(),
            'completed' => $completedQueues->map(fn ($q) => [
                'queue_number' => $q->queue_number,
                'status' => $q->status,
                'completed_at' => $q->completed_at?->format('H:i:s'),
            ])->all(),
            'updated_at' => now()->format('H:i:s'),
        ];
    }
}