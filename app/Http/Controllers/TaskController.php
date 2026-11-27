<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('is_archived', false)->latest()->get();
        return view('tasks.index', ['title' => 'Tasks for Today', 'tasks' => $tasks]);
    }

    public function create() { return view('tasks.create', ['title' => 'Create Task']); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:pending,in_progress,done'],
        ]);
        $validated['user_id'] = $request->user()->id;
        Task::create($validated);
        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        abort_if($task->is_archived, 404);
        return view('tasks.show', ['title' => 'View Task', 'task' => $task]);
    }

    public function edit(Task $task) { abort_if($task->is_archived, 404); return view('tasks.edit', ['title' => 'Edit Task', 'task' => $task]); }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:pending,in_progress,done'],
        ]);
        $wasDone = $task->status === 'done';
        $task->update($validated);
        if (!$wasDone && $task->status === 'done') {
            Mail::to(config('mail.task_recipient', env('TASK_NOTIFICATION_EMAIL', 'test@example.com')))
                ->send(new TaskCompletedMail($task));
        }
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->update(['is_archived' => true]);
        return redirect()->route('tasks.index')->with('success', 'Task archived successfully.');
    }
}
