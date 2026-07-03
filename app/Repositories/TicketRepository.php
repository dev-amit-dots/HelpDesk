<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class TicketRepository extends BaseRepository
{
    public function __construct(Ticket $model)
    {
        parent::__construct($model);
    }

    public function generateTicketNumber(): string
    {
        $prefix = 'HD-' . date('Ymd') . '-';
        $lastTicket = $this->model->where('ticket_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastTicket) {
            $lastNumber = intval(substr($lastTicket->ticket_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad((string)$newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getFilteredTickets(array $filters = [], string $role = '', int $userId = 0)
    {
        $query = $this->model->with(['category', 'customer', 'agent']);

        // Scope tickets based on user role
        if ($role === 'Customer') {
            $query->where('customer_id', $userId);
        } elseif ($role === 'Support Agent') {
            $query->where(function ($q) use ($userId) {
                $q->where('assigned_agent_id', $userId)
                  ->orWhereNull('assigned_agent_id');
            });
        }

        // Apply filters
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    public function getStats(string $role = '', int $userId = 0)
    {
        $query = $this->model;
        if ($role === 'Customer') {
            $query = $query->where('customer_id', $userId);
        } elseif ($role === 'Support Agent') {
            $query = $query->where('assigned_agent_id', $userId);
        }

        return [
            'total' => $query->count(),
            'open' => (clone $query)->where('status', 'Open')->count(),
            'pending' => (clone $query)->where('status', 'In Progress')->count(),
            'resolved' => (clone $query)->where('status', 'Resolved')->count(),
            'closed' => (clone $query)->where('status', 'Closed')->count(),
            'new' => (clone $query)->where('status', 'New')->count(),
        ];
    }
}
