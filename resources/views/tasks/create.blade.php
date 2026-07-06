<x-app-layout>
    <x-slot name="header">Create New Task</x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('tasks.store') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                   class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 placeholder:text-gray-400"
                                   placeholder="What needs to be done?">
                            @error('title') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                            <textarea name="description" rows="4"
                                      class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 placeholder:text-gray-400"
                                      placeholder="Add details...">{{ old('description') }}</textarea>
                            @error('description') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Priority</label>
                                <select name="priority"
                                        class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="Low" @selected(old('priority') === 'Low')>Low</option>
                                    <option value="Medium" @selected(old('priority') === 'Medium') selected>Medium</option>
                                    <option value="High" @selected(old('priority') === 'High')>High</option>
                                </select>
                                @error('priority') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Due Date</label>
                                <input type="date" name="due_date" value="{{ old('due_date') }}"
                                       class="w-full rounded-xl border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">
                                @error('due_date') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pt-2">
                            <button type="submit"
                                    class="px-6 py-2.5 bg-gradient-to-r from-indigo-500 to-teal-500 text-white text-sm font-medium rounded-xl hover:from-indigo-600 hover:to-teal-600 shadow-sm hover:shadow-md transition-all">
                                Create Task
                            </button>
                            <a href="{{ route('tasks.index') }}"
                               class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-sm font-medium rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
