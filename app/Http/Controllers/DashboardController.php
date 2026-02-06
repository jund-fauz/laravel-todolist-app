<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function view()
    {
        $tasks = Task::all()->where('user_id', Auth::id())->sortBy('created_at');
        return view('dashboard', ['tasks' => $tasks]);
    }

    public function store(Request $request)
    {
        $valid = $request->validate(['todo' => 'required|string|max:100']);
        if ($valid) Task::create([...$request->all(), 'user_id' => Auth::id()]);
        return redirect()->route('dashboard');
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'todo' => 'required|string|max:100',
        ]);

        $task->update([
            'todo' => $request->todo,
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('dashboard');
    }

    public function finish(Task $task)
    {
        $task->update([
            'end_date' => now()
        ]);

        return redirect()->route('dashboard');
    }
}
