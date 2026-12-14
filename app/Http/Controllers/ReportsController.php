<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $request->validate(['period' => ['sometimes', Rule::in(['7', '30', '90', '365'])]]);
        $period = (int) $request->input('period', 30);
        $from = now()->subDays($period)->startOfDay();
        $query = Ticket::where('created_at', '>=', $from);
        $total = (clone $query)->count();

        $statuses = (clone $query)->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');
        $priorities = (clone $query)->select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')->pluck('total', 'priority');
        $categories = (clone $query)->select('category_id', DB::raw('count(*) as total'))
            ->with('category')->groupBy('category_id')->orderByDesc('total')->limit(6)->get();
        $agents = User::where('role', 'agent')->where('is_active', true)
            ->withCount(['assignedTickets as active_tickets_count' => fn (Builder $tickets) => $tickets
                ->where('created_at', '>=', $from)->whereNotIn('status', ['resolved', 'closed'])])
            ->orderByDesc('active_tickets_count')->limit(8)->get();

        $bucketCount = min(12, $period);
        $bucketDays = (int) ceil($period / $bucketCount);
        $trend = collect(range($bucketCount - 1, 0))->map(function (int $offset) use ($query, $bucketDays): array {
            $start = now()->startOfDay()->subDays($offset * $bucketDays);
            $end = $start->copy()->addDays($bucketDays);

            return [
                'label' => $start->translatedFormat('d M'),
                'count' => (clone $query)->where('created_at', '>=', $start)->where('created_at', '<', $end)->count(),
            ];
        });

        $resolvedAverage = (clone $query)->whereNotNull('resolved_at')
            ->selectRaw('AVG('.$this->resolutionDurationExpression().') as average_days')->value('average_days');

        return view('reports.index', [
            'period' => $period,
            'total' => $total,
            'open' => (int) ($statuses['open'] ?? 0),
            'inProgress' => (int) ($statuses['in_progress'] ?? 0),
            'resolved' => (int) ($statuses['resolved'] ?? 0),
            'urgent' => (int) ($priorities['urgent'] ?? 0),
            'statuses' => $statuses,
            'priorities' => $priorities,
            'categories' => $categories,
            'agents' => $agents,
            'trend' => $trend,
            'averageResolutionDays' => round((float) $resolvedAverage, 1),
        ]);
    }

    private function resolutionDurationExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => '(julianday(resolved_at) - julianday(created_at))',
            'mysql' => 'TIMESTAMPDIFF(SECOND, created_at, resolved_at) / 86400',
            default => 'EXTRACT(EPOCH FROM (resolved_at - created_at)) / 86400',
        };
    }
}
