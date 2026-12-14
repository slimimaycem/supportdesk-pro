<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\StatusLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $query = Ticket::query();

        if ($user->hasRole('agent')) {
            $query->where('assigned_agent_id', $user->id);
        } elseif ($user->hasRole('client')) {
            $query->where('requester_id', $user->id);
        }

        $counts = (clone $query)->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');
        $inProgress = (int) ($counts['in_progress'] ?? 0);
        $openTickets = (int) ($counts['open'] ?? 0);
        $urgent = (clone $query)->where('priority', 'urgent')->whereNotIn('status', ['resolved', 'closed'])->count();
        $overdue = (clone $query)->whereNotNull('due_at')->where('due_at', '<', now())
            ->whereNotIn('status', ['resolved', 'closed'])->count();
        $resolvedAverage = (clone $query)->whereNotNull('resolved_at')
            ->selectRaw('AVG('.$this->resolutionDurationExpression().') as average_days')->value('average_days');

        $recentTickets = (clone $query)->with(['requester', 'assignedAgent', 'category'])
            ->latest('updated_at')->limit(6)->get();
        $urgentTickets = (clone $query)->with('requester')
            ->where('priority', 'urgent')->whereNotIn('status', ['resolved', 'closed'])
            ->orderByRaw('CASE WHEN due_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_at')->latest('updated_at')->limit(4)->get();
        $priorityCounts = (clone $query)->select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')->pluck('total', 'priority');
        $categoryCounts = (clone $query)->select('category_id', DB::raw('count(*) as total'))
            ->with('category')->groupBy('category_id')->orderByDesc('total')->limit(5)->get();
        $activities = StatusLog::whereIn('ticket_id', (clone $query)->select('id'))
            ->with(['ticket', 'user'])->latest()->limit(7)->get();

        $weekly = collect(range(6, 0))->map(function (int $daysAgo) use ($query): array {
            $day = now()->subDays($daysAgo);
            $count = (clone $query)->whereDate('created_at', $day->toDateString())->count();

            return ['label' => $day->translatedFormat('D'), 'count' => $count];
        });

        $workload = $user->hasRole('admin')
            ? User::where('role', 'agent')->where('is_active', true)
                ->withCount(['assignedTickets as active_tickets_count' => fn (Builder $tickets) => $tickets->whereNotIn('status', ['resolved', 'closed'])])
                ->orderByDesc('active_tickets_count')->limit(5)->get()
            : collect();

        return view('dashboard', [
            'total' => (clone $query)->count(),
            'open' => $openTickets,
            'inProgress' => $inProgress,
            'urgent' => $urgent,
            'overdue' => $overdue,
            'resolved' => (int) ($counts['resolved'] ?? 0),
            'closed' => (int) ($counts['closed'] ?? 0),
            'counts' => $counts,
            'priorityCounts' => $priorityCounts,
            'categoryCounts' => $categoryCounts,
            'weekly' => $weekly,
            'recentTickets' => $recentTickets,
            'urgentTickets' => $urgentTickets,
            'activities' => $activities,
            'workload' => $workload,
            'averageResolutionDays' => round((float) $resolvedAverage, 1),
        ]);
    }

    private function resolutionDurationExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "(julianday(resolved_at) - julianday(created_at))",
            'mysql' => 'TIMESTAMPDIFF(SECOND, created_at, resolved_at) / 86400',
            default => 'EXTRACT(EPOCH FROM (resolved_at - created_at)) / 86400',
        };
    }
}
