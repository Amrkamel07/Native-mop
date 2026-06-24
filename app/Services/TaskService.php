<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $tasks
    ) {}

    public function all(): Collection
    {
        return $this->tasks->all();
    }

    public function create(array $data): Task
    {
        return $this->tasks->create($data);
    }

    public function update(Task $task, array $data): bool
    {
        return $this->tasks->update($task, $data);
    }

    public function delete(Task $task): bool
    {
        return $this->tasks->delete($task);
    }
}