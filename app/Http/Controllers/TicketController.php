<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Http\Requests\CommentRequest;
use App\Services\TicketService;
use App\Services\CategoryService;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends Controller
{
    use AuthorizesRequests;

    protected TicketService $ticketService;
    protected CategoryService $categoryService;

    public function __construct(TicketService $ticketService, CategoryService $categoryService)
    {
        $this->ticketService = $ticketService;
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'category_id', 'search']);
        $tickets = $this->ticketService->getTickets($filters, Auth::user());
        $categories = $this->categoryService->getActiveCategories();
        $stats = $this->ticketService->getDashboardStats(Auth::user());

        return view('tickets.index', compact('tickets', 'categories', 'stats'));
    }

    public function create()
    {
        $this->authorize('create', Ticket::class);
        $categories = $this->categoryService->getActiveCategories();
        return view('tickets.create', compact('categories'));
    }

    public function store(TicketRequest $request)
    {
        $this->authorize('create', Ticket::class);
        $ticket = $this->ticketService->createTicket($request->validated(), Auth::id());

        return redirect()->route('tickets.show', $ticket->id)->with('toast', [
            'type' => 'success',
            'message' => 'Ticket created successfully!'
        ]);
    }

    public function show($id)
    {
        $ticket = $this->ticketService->getTicketDetails($id);
        $this->authorize('view', $ticket);

        // Load comments and activity log
        $ticket->load(['comments.user', 'activityLogs.user', 'category', 'customer', 'agent']);
        $agents = User::role('Support Agent')->get();

        return view('tickets.show', compact('ticket', 'agents'));
    }

    public function update(TicketRequest $request, $id)
    {
        $ticket = $this->ticketService->getTicketDetails($id);
        $this->authorize('update', $ticket);

        $this->ticketService->updateTicket($id, $request->validated(), Auth::user());

        return redirect()->route('tickets.show', $id)->with('toast', [
            'type' => 'success',
            'message' => 'Ticket updated successfully!'
        ]);
    }

    public function destroy($id)
    {
        $ticket = $this->ticketService->getTicketDetails($id);
        $this->authorize('delete', $ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')->with('toast', [
            'type' => 'success',
            'message' => 'Ticket deleted successfully!'
        ]);
    }

    public function storeComment(CommentRequest $request, $id)
    {
        $ticket = $this->ticketService->getTicketDetails($id);
        $this->authorize('addComment', $ticket);

        $this->ticketService->addComment($id, $request->validated(), Auth::id());

        return redirect()->route('tickets.show', $id)->with('toast', [
            'type' => 'success',
            'message' => 'Response added successfully!'
        ]);
    }
}
