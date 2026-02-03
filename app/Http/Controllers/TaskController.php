<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
// Remove unused Auth import 👇

class TaskController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        $tasks = Task::where('user_id', $userId)->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login');
        }

        Task::create([
            'title' => $request->title,
            'user_id' => $userId,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created!');
    }

    public function show($id)
    {
        $task = Task::findOrFail($id);
        if ($task->user_id != session('user_id')) abort(403);  // ✅ Fixed
        return view('tasks.show', compact('task'));
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        if ($task->user_id != session('user_id')) abort(403);  // ✅ Already good
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        if ($task->user_id != session('user_id')) abort(403);  // ✅ Fixed

        $request->validate(['title' => 'required|string|max:255']);
        $task->update(['title' => $request->title]);

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        if ($task->user_id != session('user_id')) abort(403);  // ✅ Fixed

        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }
}
