<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('agent') && $ticket->assigned_agent_id === $user->id)
            || ($user->hasRole('client') && $ticket->requester_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->hasRole('client', 'admin');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('agent') && $ticket->assigned_agent_id === $user->id);
    }

    public function assign(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    public function internalNote(User $user, Ticket $ticket): bool
    {
        return $this->view($user, $ticket) && $user->hasRole('admin', 'agent');
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('admin');
    }
}
