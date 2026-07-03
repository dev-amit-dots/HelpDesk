<?php

namespace App\Http\Controllers;

use App\Services\TicketService;
use App\Services\CategoryService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected TicketService $ticketService;
    protected CategoryService $categoryService;

    public function __construct(TicketService $ticketService, CategoryService $categoryService)
    {
        $this->ticketService = $ticketService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $user = Auth::user();
        $stats = $this->ticketService->getDashboardStats($user);
        
        // Fetch recent tickets limit 5
        $recentTickets = $this->ticketService->getTickets([], $user)->take(5);

        return view('dashboard', compact('stats', 'recentTickets'));
    }
}
