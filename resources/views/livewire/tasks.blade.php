<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white rounded-2xl shadow p-6 mb-6">
            <h1 class="text-3xl font-bold mb-6">
                Task Manager
            </h1>

            <form wire:submit="save" class="space-y-4">

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Title
                    </label>

                    <input
                        type="text"
                        wire:model="title"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring focus:ring-blue-200"
                    >

                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Description
                    </label>

                    <textarea
                        wire:model="description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring focus:ring-blue-200"
                    ></textarea>

                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700"
                    >
                        {{ $editingId ? 'Update Task' : 'Create Task' }}
                    </button>

                    @if($editingId)
                        <button
                            type="button"
                            wire:click="cancel"
                            class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600"
                        >
                            Cancel
                        </button>
                    @endif

                </div>

            </form>
        </div>

        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <div class="px-6 py-4 border-b">
                <h2 class="font-semibold text-lg">
                    Tasks
                </h2>
            </div>

            <div class="divide-y">

                @forelse($tasks as $task)

                    <div class="p-5 flex items-start justify-between">

                        <div class="flex-1">

                            <div class="flex items-center gap-3">

                                <button
                                    wire:click="toggle({{ $task->id }})"
                                    class="text-xl"
                                >
                                    {{ $task->completed ? '✅' : '⬜️' }}
                                </button>

                                <h3 class="font-semibold text-lg">
                                    {{ $task->title }}
                                </h3>

                            </div>

                            @if($task->description)
                                <p class="text-gray-600 mt-2">
                                    {{ $task->description }}
                                </p>
                            @endif

                        </div>

                        <div class="flex gap-2 ml-4">

                            <button
                                wire:click="edit({{ $task->id }})"
                                class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600"
                            >
                                Edit
                            </button>

                            <button
                                wire:click="delete({{ $task->id }})"
                                wire:confirm="Delete this task?"
                                class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                            >
                                Delete
                            </button>

                        </div>

                    </div>

                @empty

                    <div class="p-8 text-center text-gray-500">
                        No tasks found.
                    </div>

                @endforelse

            </div>

        </div>

    </div>
</div>