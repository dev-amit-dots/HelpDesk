<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-2 text-xs font-semibold text-slate-500">
                        <li><a href="{{ route('tickets.index') }}" class="hover:text-slate-350 transition">Tickets</a></li>
                        <li>
                            <svg class="w-3 h-3 mx-1 text-slate-650" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        </li>
                        <li class="text-slate-350">Ticket Detail</li>
                    </ol>
                </nav>
                <h2 class="font-extrabold text-3xl tracking-tight bg-gradient-to-r from-slate-100 via-slate-300 to-indigo-200 bg-clip-text text-transparent">
                    Ticket #{{ $ticket->ticket_number }}
                </h2>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('tickets.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-xl font-bold text-xs text-slate-200 uppercase tracking-widest hover:bg-slate-700 transition">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left 2 Columns: Main Info, Comments & Timeline -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Ticket Main Description card -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl space-y-4">
                    <div class="flex justify-between items-start">
                        <h1 class="text-xl font-extrabold text-slate-100">{{ $ticket->subject }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-slate-800 text-indigo-400 border border-slate-700/60">
                            {{ $ticket->category->name }}
                        </span>
                    </div>

                    <div class="text-sm text-slate-300 bg-slate-950/40 p-4 rounded-xl border border-slate-800 whitespace-pre-wrap leading-relaxed">
                        {{ $ticket->description }}
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-2 text-xs text-slate-500 font-semibold">
                        <div>Submitted {{ $ticket->created_at->format('M d, Y h:i A') }}</div>
                        <div class="h-1 w-1 bg-slate-800 rounded-full"></div>
                        <div>Last updated {{ $ticket->updated_at->diffForHumans() }}</div>
                    </div>
                </div>

                <!-- Responses Timeline Section -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-slate-100">Communication Timeline</h3>
                    
                    @if($ticket->comments->isEmpty())
                        <div class="bg-slate-900/60 backdrop-blur-md p-8 rounded-2xl border border-slate-800 shadow-xl text-center">
                            <p class="text-slate-500 text-sm font-medium">No replies added yet. Be the first to start the conversation.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($ticket->comments as $comment)
                                <div class="p-6 rounded-2xl border {{ $comment->is_internal ? 'bg-amber-500/5 border-amber-500/20 text-slate-300' : 'bg-slate-900/60 border-slate-800 text-slate-300' }} shadow-xl space-y-3">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-bold text-sm text-slate-200">{{ $comment->user->name }}</span>
                                            @if($comment->is_internal)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                                    Internal Note
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-slate-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-sm leading-relaxed">{{ $comment->content }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Add comment response box -->
                @can('addComment', $ticket)
                    <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl">
                        <h3 class="text-sm font-bold text-slate-100 mb-4">Post a Response</h3>
                        <form action="{{ route('tickets.comments.store', $ticket->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <textarea name="content" class="w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm" rows="4" required placeholder="Type your response or update details..."></textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('content')" />
                            </div>

                            <div class="flex items-center justify-between">
                                @if(Auth::user()->hasRole('Administrator') || Auth::user()->hasRole('Support Agent'))
                                    <div class="flex items-center">
                                        <input type="checkbox" id="is_internal" name="is_internal" value="1" class="rounded border-slate-800 bg-slate-950 text-indigo-600 focus:ring-indigo-500">
                                        <label for="is_internal" class="ms-2 text-xs font-bold text-slate-500 uppercase tracking-widest">Internal Note (Visible to Agents only)</label>
                                    </div>
                                @else
                                    <div></div>
                                @endif

                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 shadow-lg shadow-indigo-600/30 transition">
                                    Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>

            <!-- Right Column: Settings & Details Sidebar -->
            <div class="space-y-8">
                
                <!-- Ticket Properties Card -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl space-y-6">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-slate-550 border-b border-slate-800 pb-3">Properties</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-550">Status</span>
                            <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                {{ $ticket->status }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-550">Priority</span>
                            <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                {{ $ticket->priority }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-550">Customer</span>
                            <span class="text-slate-200 font-bold">{{ $ticket->customer->name }}</span>
                        </div>

                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-550">Assigned Agent</span>
                            <span class="text-slate-200 font-bold">{{ $ticket->agent ? $ticket->agent->name : 'Unassigned' }}</span>
                        </div>

                        <div class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-550">Due Date</span>
                            <span class="text-slate-200 font-bold">{{ $ticket->due_date ? $ticket->due_date->format('M d, Y') : 'None set' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Settings Action panel (For Admin and Agents) -->
                @can('update', $ticket)
                    <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl space-y-6">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-550 border-b border-slate-800 pb-3">Update Properties</h3>

                        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="status" class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Status</label>
                                <select name="status" id="status" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="New" {{ $ticket->status === 'New' ? 'selected' : '' }} class="bg-slate-900">New</option>
                                    <option value="Open" {{ $ticket->status === 'Open' ? 'selected' : '' }} class="bg-slate-900">Open</option>
                                    <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }} class="bg-slate-900">In Progress</option>
                                    <option value="Waiting for Customer" {{ $ticket->status === 'Waiting for Customer' ? 'selected' : '' }} class="bg-slate-900">Waiting for Customer</option>
                                    <option value="Resolved" {{ $ticket->status === 'Resolved' ? 'selected' : '' }} class="bg-slate-900">Resolved</option>
                                    <option value="Closed" {{ $ticket->status === 'Closed' ? 'selected' : '' }} class="bg-slate-900">Closed</option>
                                </select>
                            </div>

                            <div>
                                <label for="priority" class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Priority</label>
                                <select name="priority" id="priority" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="Low" {{ $ticket->priority === 'Low' ? 'selected' : '' }} class="bg-slate-900">Low</option>
                                    <option value="Medium" {{ $ticket->priority === 'Medium' ? 'selected' : '' }} class="bg-slate-900">Medium</option>
                                    <option value="High" {{ $ticket->priority === 'High' ? 'selected' : '' }} class="bg-slate-900">High</option>
                                    <option value="Critical" {{ $ticket->priority === 'Critical' ? 'selected' : '' }} class="bg-slate-900">Critical</option>
                                </select>
                            </div>

                            @if(Auth::user()->hasRole('Administrator') || Auth::user()->hasRole('Support Agent'))
                                <div>
                                    <label for="assigned_agent_id" class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Assign Agent</label>
                                    <select name="assigned_agent_id" id="assigned_agent_id" class="mt-1.5 block w-full rounded-xl border-slate-800 bg-slate-950/60 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="" class="bg-slate-900">Unassigned</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ $ticket->assigned_agent_id === $agent->id ? 'selected' : '' }} class="bg-slate-900">
                                                {{ $agent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 shadow-lg shadow-indigo-600/30 transition">
                                Update Properties
                            </button>
                        </form>
                    </div>
                @endcan

                <!-- Activity Log Card -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-slate-550 border-b border-slate-800 pb-3">Activity Log</h3>
                    
                    <div class="flow-root">
                        <ul role="list" class="-mb-8">
                            @foreach($ticket->activityLogs as $log)
                                <li>
                                    <div class="relative pb-8">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-800" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center ring-4 ring-slate-950">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </span>
                                            </div>
                                            <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                                <div>
                                                    <p class="text-xs font-bold text-slate-350">{{ $log->action }}</p>
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $log->description }}</p>
                                                </div>
                                                <div class="text-right text-[10px] font-semibold text-slate-500 whitespace-nowrap">
                                                    {{ $log->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
