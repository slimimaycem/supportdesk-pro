<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(Ticket::PRIORITIES))],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'agent' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'agent')],
            'scope' => ['nullable', Rule::in(['mine'])],
        ]);
        $tickets = Ticket::with(['requester', 'assignedAgent', 'category'])
            ->when($request->input('scope') === 'mine', fn (Builder $query) => $query->where('requester_id', $request->user()->id))
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->string('status')))
            ->when($request->filled('priority'), fn (Builder $query) => $query->where('priority', $request->string('priority')))
            ->when($request->filled('category'), fn (Builder $query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('agent'), fn (Builder $query) => $query->where('assigned_agent_id', $request->integer('agent')))
            ->when($request->filled('q'), function (Builder $query) use ($request): void {
                $term = '%'.$request->string('q').'%';
                $query->where(fn (Builder $inner) => $inner->where('reference', 'like', $term)
                    ->orWhere('title', 'like', $term)->orWhere('description', 'like', $term));
            })
            ->latest()->cursor();

        return response()->streamDownload(function () use ($tickets): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Référence', 'Sujet', 'Demandeur', 'Agent', 'Catégorie', 'Priorité', 'Statut', 'Créé le', 'Échéance']);
            foreach ($tickets as $ticket) {
                fputcsv($output, array_map($this->safeCell(...), [
                    $ticket->reference,
                    $ticket->title,
                    $ticket->requester->name,
                    $ticket->assignedAgent?->name ?? 'Non assigné',
                    $ticket->category->name,
                    Ticket::PRIORITIES[$ticket->priority] ?? $ticket->priority,
                    Ticket::STATUSES[$ticket->status] ?? $ticket->status,
                    $ticket->created_at->format('d/m/Y H:i'),
                    $ticket->due_at?->format('d/m/Y H:i') ?? '',
                ]));
            }
            fclose($output);
        }, 'supportdesk-tickets-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function safeCell(string $value): string
    {
        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'".$value : $value;
    }
}
