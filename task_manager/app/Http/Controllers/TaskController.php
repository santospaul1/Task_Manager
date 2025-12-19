<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    /**
     * List tasks with pagination, sorting, and filtering
     */
    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id());

        // Filtering
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        // Sorting (safe whitelist)
        $sortBy = $request->get('sort_by', 'due_date');
        $direction = $request->get('direction', 'asc');
        if (!in_array($sortBy, ['title', 'due_date', 'created_at'])) {
            $sortBy = 'due_date';
        }
        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }
        $query->orderBy($sortBy, $direction);

        // Pagination (default 10 per page)
        $perPage = (int) $request->get('per_page', 10);

        return $query->paginate($perPage);

    }

    /**
     * Show a single task (only if owned by user)
     */
    public function show(Task $task)
    {
        $this->authorizeTask($task);
        return new TaskResource($task);
    }

    /**
     * Create a new task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task = Task::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return new TaskResource($task);
    }

    /**
     * Update an existing task
     */
    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update($validated);

        return new TaskResource($task);
    }

    /**
     * Delete a task
     */
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }

    /**
     * Helper: ensure task belongs to current user
     */
    protected function authorizeTask(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
