<x-app-layout>
    <x-slot name="header">{{ $task->title }}</x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex flex-wrap gap-2">
                        @php
                            $pColors = ['Low' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300', 'Medium' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400', 'High' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400'];
                            $sColors = ['Completed' => 'bg-green-50 text-green-600 dark:bg-green-900/30 dark:text-green-400', 'Pending' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400'];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-medium {{ $pColors[$task->priority] }}">{{ $task->priority }}</span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium {{ $sColors[$task->status] }}">
                            {{ $task->status === 'Completed' ? '✓' : '○' }} {{ $task->status }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Description</label>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $task->description ?? 'No description provided.' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Due Date</label>
                            <p class="text-gray-700 dark:text-gray-300">{{ $task->due_date ? date('d M Y', strtotime($task->due_date)) : 'Not set' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Created</label>
                            <p class="text-gray-700 dark:text-gray-300">{{ $task->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-teal-500 text-white text-sm font-medium rounded-xl hover:from-indigo-600 hover:to-teal-600 shadow-sm hover:shadow-md transition-all inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                        <form action="{{ route('tasks.toggle-status', $task) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $task->status === 'Completed' ? 'bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-900/20 dark:text-amber-400' : 'bg-green-50 text-green-600 hover:bg-green-100 dark:bg-green-900/20 dark:text-green-400' }}">
                                {{ $task->status === 'Completed' ? 'Mark as Pending' : 'Mark as Completed' }}
                            </button>
                        </form>
                        <a href="{{ route('tasks.index') }}"
                           class="px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm font-medium rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
