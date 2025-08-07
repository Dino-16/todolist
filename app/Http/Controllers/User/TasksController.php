<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasks;
use Illuminate\Support\Facades\Auth;


class TasksController extends Controller
{
    public function index() 
    {   
        $tasks = Auth::user()->tasks()->latest()->get();
        return view('user.tasks', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

         Auth::user()->tasks()->create($request->all());

        return redirect()->back()->with('success', 'Task created successfully');
    }

    public function update(Request $request, Tasks $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_complete' => 'required|boolean',
        ]);

        $task->update($validated);

        return redirect()->route('tasks')->with('success', 'Task updated!');
    }

    public function destroy(Tasks $task)
    {
        $task->delete();

        return redirect()->route('tasks');
    }
}
