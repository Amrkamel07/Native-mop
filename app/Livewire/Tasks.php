<?php

namespace App\Livewire;

use App\Models\Task;
use App\Services\TaskService;
use Livewire\Component;

class Tasks extends Component
{
    public string $title = '';
    public ?string $description = null;
    public ?int $editingId = null;

    public function save(TaskService $taskService): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        if ($this->editingId) {
            $task = Task::findOrFail($this->editingId);
            $taskService->update($task, $data);
        } else {
            $taskService->create($data);
        }

        $this->resetForm();
    }

    public function edit(Task $task): void
    {
        $this->editingId = $task->id;
        $this->title = $task->title;
        $this->description = $task->description;
    }

    public function delete(TaskService $taskService, Task $task): void
    {
        $taskService->delete($task);

        if ($this->editingId === $task->id) {
            $this->resetForm();
        }
    }

    public function toggle(TaskService $taskService, Task $task): void
    {
        $taskService->update($task, [
            'completed' => ! $task->completed,
        ]);
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['title', 'description', 'editingId']);
        $this->resetValidation();
    }
public function render(TaskService $taskService)
{
    return view('livewire.tasks', [
        'tasks' => $taskService->all(),
    ])->layout('layouts.app');
}
}