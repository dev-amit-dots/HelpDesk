<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
            <h2 class="font-extrabold text-3xl tracking-tight bg-gradient-to-r from-slate-100 via-slate-300 to-indigo-200 bg-clip-text text-transparent">
                {{ __('Tickets Hub') }}
            </h2>
            @can('create', App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 shadow-lg shadow-indigo-600/30 transition duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Ticket
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Stats Dashboard Banner -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Tickets</p>
                        <p class="text-2xl font-black text-slate-100 mt-2">{{ $stats['total'] }}</p>
                    </div>
                    <div class="p-3 bg-indigo-500/10 border border-indigo-500/20 rounded-xl text-indigo-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>

                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Open Tickets</p>
                        <p class="text-2xl font-black text-slate-100 mt-2">{{ $stats['open'] + $stats['new'] }}</p>
                    </div>
                    <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-emerald-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">In Progress</p>
                        <p class="text-2xl font-black text-slate-100 mt-2">{{ $stats['pending'] }}</p>
                    </div>
                    <div class="p-3 bg-amber-500/10 border border-amber-500/20 rounded-xl text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Closed Tickets</p>
                        <p class="text-2xl font-black text-slate-100 mt-2">{{ $stats['closed'] }}</p>
                    </div>
                    <div class="p-3 bg-slate-800 border border-slate-700 rounded-xl text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Filter Panel -->
            <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl">
                <form action="{{ route('tickets.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="search" class="text-xs font-bold text-slate-500 uppercase tracking-widest">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Subject, ID..." class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div>
                        <label for="status" class="text-xs font-bold text-slate-500 uppercase tracking-widest">Status</label>
                        <select name="status" id="status" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="" class="bg-slate-900">All Statuses</option>
                            <option value="New" {{ request('status') === 'New' ? 'selected' : '' }} class="bg-slate-900">New</option>
                            <option value="Open" {{ request('status') === 'Open' ? 'selected' : '' }} class="bg-slate-900">Open</option>
                            <option value="In Progress" {{ request('status') === 'In Progress' ? 'selected' : '' }} class="bg-slate-900">In Progress</option>
                            <option value="Waiting for Customer" {{ request('status') === 'Waiting for Customer' ? 'selected' : '' }} class="bg-slate-900">Waiting for Customer</option>
                            <option value="Resolved" {{ request('status') === 'Resolved' ? 'selected' : '' }} class="bg-slate-900">Resolved</option>
                            <option value="Closed" {{ request('status') === 'Closed' ? 'selected' : '' }} class="bg-slate-900">Closed</option>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="text-xs font-bold text-slate-500 uppercase tracking-widest">Priority</label>
                        <select name="priority" id="priority" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="" class="bg-slate-900">All Priorities</option>
                            <option value="Low" {{ request('priority') === 'Low' ? 'selected' : '' }} class="bg-slate-900">Low</option>
                            <option value="Medium" {{ request('priority') === 'Medium' ? 'selected' : '' }} class="bg-slate-900">Medium</option>
                            <option value="High" {{ request('priority') === 'High' ? 'selected' : '' }} class="bg-slate-900">High</option>
                            <option value="Critical" {{ request('priority') === 'Critical' ? 'selected' : '' }} class="bg-slate-900">Critical</option>
                        </select>
                    </div>

                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 h-[38px]">
                            Filter
                        </button>
                        <a href="{{ route('tickets.index') }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl font-bold text-xs text-slate-200 uppercase tracking-widest hover:bg-slate-750 focus:outline-none transition duration-150 h-[38px]">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tickets List Table -->
            <div class="bg-slate-900/60 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl border border-slate-800">
                @if($tickets->isEmpty())
                    <div class="text-center py-16">
                        <svg class="mx-auto h-12 w-12 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-slate-300">No tickets found</h3>
                        <p class="mt-1 text-sm text-slate-500">There are no tickets matching your current search parameters.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-850">
                            <thead class="bg-slate-950/20">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Ticket</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Category</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Priority</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Customer</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Assigned Agent</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-widest">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-850 bg-slate-900/10">
                                @foreach($tickets as $ticket)
                                    <tr class="hover:bg-slate-800/20 transition duration-150">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-bold text-indigo-400">
                                                <a href="{{ route('tickets.show', $ticket->id) }}" class="hover:underline">
                                                    #{{ $ticket->ticket_number }}
                                                </a>
                                            </div>
                                            <div class="text-sm font-bold text-slate-200 mt-0.5 truncate max-w-xs">{{ $ticket->subject }}</div>
                                            <div class="text-xs text-slate-500 mt-0.5">Created {{ $ticket->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700/60">
                                                {{ $ticket->category->name }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $priorityColors = [
                                                    'Low' => 'bg-slate-800/80 text-slate-400 border border-slate-700',
                                                    'Medium' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                                    'High' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                                    'Critical' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $priorityColors[$ticket->priority] ?? 'bg-slate-800 text-slate-400' }}">
                                                {{ $ticket->priority }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusColors = [
                                                    'New' => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                                                    'Open' => 'bg-sky-500/10 text-sky-400 border border-sky-500/20',
                                                    'In Progress' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                                    'Waiting for Customer' => 'bg-orange-500/10 text-orange-400 border border-orange-500/20',
                                                    'Resolved' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                                    'Closed' => 'bg-slate-800 text-slate-400 border border-slate-700',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusColors[$ticket->status] ?? 'bg-slate-800 text-slate-405' }}">
                                                {{ $ticket->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ $ticket->customer->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                            {{ $ticket->agent ? $ticket->agent->name : 'Unassigned' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold">
                                            <a href="{{ route('tickets.show', $ticket->id) }}" class="text-indigo-400 hover:text-indigo-300 transition">View Details</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                        {{ $tickets->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
