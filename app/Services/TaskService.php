<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function getAllTasks()
    {
        return Task::orderByRaw("
            CASE priority
                WHEN 'Urgent' THEN 1
                WHEN 'High' THEN 2
                WHEN 'Medium' THEN 3
                WHEN 'Low' THEN 4
            END
        ")
        ->orderByDesc('created_at')
        ->get();
    }

    public function createTask(array $data)
    {
        return Task::create($data);
    }

    public function getTaskById(int $id)
    {
        return Task::findOrFail($id);
    }

    public function updateTask(int $id, array $data)
    {
        $task = $this->getTaskById($id);

        $task->update($data);

        return $task;
    }

    public function deleteTask(int $id)
    {
        $task = $this->getTaskById($id);

        return $task->delete();
    }
}
