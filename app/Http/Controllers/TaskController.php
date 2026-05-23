<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $status = $request->status;

        $tasks = Task::where('user_id', Auth::id())

            ->when($search, function ($query) use ($search) {

                return $query->where('title', 'like', "%{$search}%");

            })

            ->when($status, function ($query) use ($status) {

                return $query->where('status', $status);

            })

            ->latest()

            ->get();

        $totalTasks = Task::where('user_id', Auth::id())->count();

        $completedTasks = Task::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->count();

        $pendingTasks = Task::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'completedTasks',
            'pendingTasks'
        ));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required',

            'description' => 'required',

            'status' => 'required',

            'priority' => 'required',

            'due_date' => 'required',

            'due_time' => 'required',

        ]);

        Task::create([

            'user_id' => Auth::id(),

            'title' => $request->title,

            'description' => $request->description,

            'status' => $request->status,

            'priority' => $request->priority,

            'due_date' => $request->due_date,

            'due_time' => $request->due_time,

        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    public function edit(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $request->validate([

            'title' => 'required',

            'description' => 'required',

            'status' => 'required',

            'priority' => 'required',

            'due_date' => 'required',

            'due_time' => 'required',

        ]);

        $task->update([

            'title' => $request->title,

            'description' => $request->description,

            'status' => $request->status,

            'priority' => $request->priority,

            'due_date' => $request->due_date,

            'due_time' => $request->due_time,

        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }
}