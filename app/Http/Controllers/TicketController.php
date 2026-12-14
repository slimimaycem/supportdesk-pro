<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Category;
use App\Models\Comment;
use App\Models\StatusLog;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ticket::class);
        $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(Ticket::PRIORITIES))],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'agent' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'agent')],
            'scope' => ['nullable', Rule::in(['mine'])],
        ]);
        $tickets = $this->visibleTickets($request->user(), $request->input('scope') === 'mine')
            ->with(['requester', 'assignedAgent', 'category'])
            ->when($request->filled('q'), function (Builder $query) use ($request): void {
                $term = '%'.$request->string('q').'%';
                $query->where(fn (Builder $subquery) => $subquery->where('reference', 'like', $term)
                    ->orWhere('title', 'like', $term)->orWhere('description', 'like', $term));
            })
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->string('status')))
            ->when($request->filled('priority'), fn (Builder $query) => $query->where('priority', $request->string('priority')))
            ->when($request->filled('category'), fn (Builder $query) => $query->where('category_id', $request->integer('category')))
            ->when($request->user()->hasRole('admin') && $request->filled('agent'), fn (Builder $query) => $query->where('assigned_agent_id', $request->integer('agent')))
            ->latest('updated_at')->paginate(10)->withQueryString();

        return view('tickets.index', [
            'tickets' => $tickets,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'agents' => User::where('role', 'agent')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        return view('tickets.create', ['categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = DB::transaction(function () use ($request): Ticket {
            $ticket = Ticket::create([
                ...$request->validated(),
                'requester_id' => $request->user()->id,
                'status' => 'open',
            ]);
            $ticket->statusLogs()->create([
                'user_id' => $request->user()->id,
                'event' => 'created',
                'new_value' => 'Ticket créé',
            ]);

            return $ticket;
        });

        return redirect()->route('tickets.show', $ticket)->with('success', 'Votre demande a bien été créée.');
    }

    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);
        $ticket->load(['requester', 'assignedAgent', 'category', 'statusLogs.user']);
        $ticket->setRelation('comments', $ticket->comments()
            ->when(auth()->user()->hasRole('client'), fn (Builder $query) => $query->where('is_internal', false))
            ->with('user')->oldest()->get());

        return view('tickets.show', [
            'ticket' => $ticket,
            'agents' => User::where('role', 'agent')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, $request, $ticket): void {
            foreach ($data as $field => $value) {
                $old = $ticket->getAttribute($field);
                $new = $value;
                if ($field === 'due_at' && $value) {
                    $new = now()->parse($value);
                }
                if ((string) $old === (string) $new) {
                    continue;
                }
                $ticket->setAttribute($field, $new);
                $ticket->statusLogs()->create([
                    'user_id' => $request->user()->id,
                    'event' => $field === 'status' ? 'status_changed' : ($field === 'assigned_agent_id' ? 'assigned' : 'updated'),
                    'field' => $field,
                    'old_value' => $this->displayValue($field, $old),
                    'new_value' => $this->displayValue($field, $new),
                ]);
            }

            if (($data['status'] ?? null) === 'resolved' && ! $ticket->resolved_at) {
                $ticket->resolved_at = now();
            } elseif (($data['status'] ?? null) === 'closed') {
                $ticket->closed_at = now();
            }
            if (($data['status'] ?? null) && ! in_array($data['status'], ['resolved', 'closed'], true)) {
                $ticket->resolved_at = null;
                $ticket->closed_at = null;
            }
            $ticket->save();
        });

        return back()->with('success', 'Le ticket a été mis à jour.');
    }

    public function comment(StoreCommentRequest $request, Ticket $ticket): RedirectResponse
    {
        Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            ...$request->validated(),
            'is_internal' => $request->boolean('is_internal'),
        ]);
        $ticket->statusLogs()->create([
            'user_id' => $request->user()->id,
            'event' => $request->boolean('is_internal') ? 'internal_note_added' : 'comment_added',
            'new_value' => $request->user()->name.' a ajouté un message.',
        ]);

        return back()->with('success', 'Votre message a été ajouté.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Le ticket a été supprimé.');
    }

    private function visibleTickets(User $user, bool $mine = false): Builder
    {
        return Ticket::query()
            ->when($user->hasRole('agent'), fn (Builder $query) => $query->where('assigned_agent_id', $user->id))
            ->when($user->hasRole('client') || ($user->hasRole('admin') && $mine), fn (Builder $query) => $query->where('requester_id', $user->id));
    }

    private function displayValue(string $field, mixed $value): ?string
    {
        if ($field === 'assigned_agent_id') {
            return $value ? User::find($value)?->name : 'Non assigné';
        }

        return $value === null ? null : (string) $value;
    }
}
