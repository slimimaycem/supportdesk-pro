<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Ticket::class);
        $request->validate([
            'status' => ['sometimes', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['sometimes', Rule::in(array_keys(Ticket::PRIORITIES))],
        ]);
        $tickets = Ticket::query()
            ->when($request->user()->hasRole('agent'), fn (Builder $query) => $query->where('assigned_agent_id', $request->user()->id))
            ->when($request->user()->hasRole('client'), fn (Builder $query) => $query->where('requester_id', $request->user()->id))
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->string('status')))
            ->when($request->filled('priority'), fn (Builder $query) => $query->where('priority', $request->string('priority')))
            ->with(['requester', 'assignedAgent', 'category'])->latest()->paginate(15);

        return TicketResource::collection($tickets);
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        $ticket = DB::transaction(function () use ($request): Ticket {
            $ticket = Ticket::create([...$request->validated(), 'requester_id' => $request->user()->id, 'status' => 'open']);
            $ticket->statusLogs()->create([
                'user_id' => $request->user()->id,
                'event' => 'created',
                'new_value' => 'Ticket créé via API',
            ]);

            return $ticket;
        });
        $ticket->load(['requester', 'assignedAgent', 'category']);

        return (new TicketResource($ticket))->response()->setStatusCode(201);
    }

    public function show(Ticket $ticket): TicketResource
    {
        $this->authorize('view', $ticket);
        $ticket->load(['requester', 'assignedAgent', 'category'])
            ->load(['publicComments.user']);

        return new TicketResource($ticket);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): TicketResource
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, $request, $ticket): void {
            foreach ($data as $field => $value) {
                $old = $ticket->getAttribute($field);
                if ((string) $old === (string) $value) {
                    continue;
                }
                $ticket->setAttribute($field, $value);
                $ticket->statusLogs()->create([
                    'user_id' => $request->user()->id,
                    'event' => $field === 'status' ? 'status_changed' : 'updated',
                    'field' => $field,
                    'old_value' => $old === null ? null : (string) $old,
                    'new_value' => (string) $value,
                ]);
            }
            if (($data['status'] ?? null) === 'resolved' && ! $ticket->resolved_at) {
                $ticket->resolved_at = now();
            }
            if (($data['status'] ?? null) === 'closed') {
                $ticket->closed_at = now();
            } elseif (($data['status'] ?? null) === 'resolved') {
                $ticket->closed_at = null;
            } elseif (isset($data['status'])) {
                $ticket->resolved_at = null;
                $ticket->closed_at = null;
            }
            $ticket->save();
        });
        $ticket->load(['requester', 'assignedAgent', 'category']);

        return new TicketResource($ticket);
    }

    public function comment(StoreCommentRequest $request, Ticket $ticket): JsonResponse
    {
        $comment = Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
            'is_internal' => false,
        ]);
        $ticket->statusLogs()->create([
            'user_id' => $request->user()->id,
            'event' => 'comment_added',
            'new_value' => 'Commentaire ajouté via API',
        ]);
        $comment->load('user');

        return response()->json([
            'data' => [
                'id' => $comment->id,
                'body' => $comment->body,
                'author' => ['id' => $comment->user->id, 'name' => $comment->user->name],
                'created_at' => $comment->created_at,
            ],
        ], 201);
    }
}
