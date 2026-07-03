<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->hasRole('Administrator')) {
            return true;
        }

        if ($user->hasRole('Support Agent')) {
            return $ticket->assigned_agent_id === $user->id || is_null($ticket->assigned_agent_id);
        }

        return $ticket->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Customer') || $user->hasRole('Administrator');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->hasRole('Administrator')) {
            return true;
        }

        if ($user->hasRole('Support Agent')) {
            return $ticket->assigned_agent_id === $user->id || is_null($ticket->assigned_agent_id);
        }

        // Customers can only update / close their own ticket if it is not resolved or closed
        return $ticket->customer_id === $user->id && !in_array($ticket->status, ['Resolved', 'Closed']);
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('Administrator');
    }

    public function addComment(User $user, Ticket $ticket): bool
    {
        if ($user->hasRole('Administrator')) {
            return true;
        }

        if ($user->hasRole('Support Agent')) {
            return $ticket->assigned_agent_id === $user->id || is_null($ticket->assigned_agent_id);
        }

        return $ticket->customer_id === $user->id;
    }
}
