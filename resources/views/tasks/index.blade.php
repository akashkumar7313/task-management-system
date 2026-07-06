<x-app-layout>
    <x-slot name="header">My Tasks</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                @if(session('success'))
                    <div class="mx-5 mt-5 px-4 py-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-sm font-medium text-green-600 dark:text-green-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="p-5 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                         <form method="GET" action="{{ route('tasks.index') }}" id="search-form" class="flex flex-col sm:flex-row gap-3 flex-1 w-full">
                            <div class="flex-1">
                                <input type="text" name="search" placeholder="Search tasks..." value="{{ request('search') }}"
                                       class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                                       oninput="clearTimeout(this.debounce); this.debounce=setTimeout(()=>this.form.submit(), 400)">
                            </div>
                            <select name="priority" onchange="this.form.submit()"
                                    class="rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Priorities</option>
                                <option value="Low" @selected(request('priority') === 'Low')>Low</option>
                                <option value="Medium" @selected(request('priority') === 'Medium')>Medium</option>
                                <option value="High" @selected(request('priority') === 'High')>High</option>
                            </select>
                            <select name="status" onchange="this.form.submit()"
                                    class="rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Statuses</option>
                                <option value="Pending" @selected(request('status') === 'Pending')>Pending</option>
                                <option value="Completed" @selected(request('status') === 'Completed')>Completed</option>
                            </select>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-teal-500 text-white text-sm font-medium rounded-xl hover:from-indigo-600 hover:to-teal-600 transition-all">
                                Filter
                            </button>
                            @if(request()->anyFilled(['search', 'priority', 'status']))
                                <a href="{{ route('tasks.index') }}"
                                   class="px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm font-medium rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all inline-flex items-center">
                                    Clear
                                </a>
                            @endif
                        </form>
                        <a href="{{ route('tasks.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-teal-500 text-white text-sm font-medium rounded-xl hover:from-indigo-600 hover:to-teal-600 shadow-sm hover:shadow-md transition-all shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            New Task
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    @if($tasks->count())
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Task</th>
                                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden md:table-cell">Due Date</th>
                                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden sm:table-cell">Priority</th>
                                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($tasks as $task)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-2 h-2 rounded-full {{ $task->status === 'Completed' ? 'bg-green-400' : 'bg-amber-400' }}"></div>
                                                <a href="{{ route('tasks.show', $task) }}" class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400">
                                                    {{ $task->title }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 hidden md:table-cell">
                                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                                {{ $task->due_date ? date('d M Y', strtotime($task->due_date)) : '—' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 hidden sm:table-cell">
                                            @php $colors = ['Low' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300', 'Medium' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400', 'High' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400'] @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium {{ $colors[$task->priority] }}">
                                                {{ $task->priority }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($task->status === 'Completed')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-green-50 text-green-600 dark:bg-green-900/30 dark:text-green-400">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    Done
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                                    Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <form action="{{ route('tasks.toggle-status', $task) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button type="submit"
                                                            class="p-2 rounded-lg {{ $task->status === 'Completed' ? 'text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-900/20' : 'text-green-500 hover:bg-green-50 dark:hover:bg-green-900/20' }} transition-colors"
                                                            title="{{ $task->status === 'Completed' ? 'Mark pending' : 'Mark complete' }}">
                                                        @if($task->status === 'Completed')
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        @else
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        @endif
                                                    </button>
                                                </form>
                                                <a href="{{ route('tasks.edit', $task) }}"
                                                   class="p-2 rounded-lg text-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
                                                   title="Edit">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </a>
                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                            class="p-2 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
                                                            title="Delete">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
                            {{ $tasks->links() }}
                        </div>
                    @else
                        <div class="text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-gray-500 dark:text-gray-400 text-lg font-medium mb-1">No tasks found</p>
                            <p class="text-gray-400 dark:text-gray-500 text-sm">Get started by creating your first task.</p>
                            <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-teal-500 text-white text-sm font-medium rounded-xl hover:from-indigo-600 hover:to-teal-600 transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Create Task
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
