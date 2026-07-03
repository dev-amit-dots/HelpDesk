<?php

namespace App\Services;

use App\Repositories\TicketRepository;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class TicketService extends BaseService
{
    protected TicketRepository $repository;

    public function __construct(TicketRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getTickets(array $filters, $user)
    {
        $role = $user->hasRole('Administrator') ? 'Administrator' : ($user->hasRole('Support Agent') ? 'Support Agent' : 'Customer');
        return $this->repository->getFilteredTickets($filters, $role, $user->id);
    }

    public function getDashboardStats($user)
    {
        $role = $user->hasRole('Administrator') ? 'Administrator' : ($user->hasRole('Support Agent') ? 'Support Agent' : 'Customer');
        return $this->repository->getStats($role, $user->id);
    }

    public function createTicket(array $data, int $customerId)
    {
        $data['ticket_number'] = $this->repository->generateTicketNumber();
        $data['customer_id'] = $customerId;
        $data['status'] = 'New';

        $ticket = $this->repository->create($data);

        $this->logActivity($ticket->id, 'Ticket Created', "Ticket #{$ticket->ticket_number} was created.");

        return $ticket;
    }

    public function updateTicket(int $id, array $data, $user)
    {
        $ticket = $this->repository->findOrFail($id);
        $oldStatus = $ticket->status;
        $oldAgent = $ticket->assigned_agent_id;

        $ticket = $this->repository->update($id, $data);

        if ($oldStatus !== $ticket->status) {
            $this->logActivity($ticket->id, 'Status Changed', "Status changed from {$oldStatus} to {$ticket->status}.", [
                'old' => $oldStatus,
                'new' => $ticket->status
            ]);
        }

        if ($oldAgent !== $ticket->assigned_agent_id) {
            $agentName = $ticket->agent ? $ticket->agent->name : 'Unassigned';
            $this->logActivity($ticket->id, 'Ticket Assigned', "Ticket assigned to {$agentName}.", [
                'agent_id' => $ticket->assigned_agent_id
            ]);
        }

        return $ticket;
    }

    public function addComment(int $ticketId, array $data, int $userId)
    {
        $ticket = $this->repository->findOrFail($ticketId);
        $comment = $ticket->comments()->create([
            'user_id' => $userId,
            'content' => $data['content'],
            'is_internal' => $data['is_internal'] ?? false
        ]);

        $type = ($data['is_internal'] ?? false) ? 'Internal Note Added' : 'Reply Added';
        $this->logActivity($ticketId, $type, "A response was added to the ticket.");

        return $comment;
    }

    public function getTicketDetails(int $id)
    {
        return $this->repository->findOrFail($id, ['*']);
    }

    protected function logActivity(int $ticketId, string $action, string $description, array $properties = null)
    {
        ActivityLog::create([
            'ticket_id' => $ticketId,
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'properties' => $properties
        ]);
    }
}
