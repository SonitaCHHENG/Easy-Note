<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    //
    public function index(Request $request){
        $query = auth()->user()->tasks();

        $filter = $request->query('filter', 'all');

        if($filter == 'today'){
            $query->whereDate('due_date', today());
        }
        elseif($filter =='week'){
            $query->whereBetween('due_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }
        elseif($filter == 'month'){
            $query->whereMonth('due_date', now()->month)
                  ->whereYear('due_date', now()->year);
        }
        elseif($filter == 'overdue'){
            $query->whereDate('due_date', '<', today())
                  ->where('status', 'pending');  
        }  
        //search tasks by little
        if ($request->has('search') && $request->search != ''){
            $query->where('title', 'like', '%' .$request->search . '%');
        }
        //filter by category
        if($request->category != ''){
            $query->where('category', $request->category);
        }

        //filter by priority
        if ($request->priority != ''){
            $query->where('priority', $request->priority);
        }
        //filter by status 
        if ($request->status != '') {
            $query->where('status', $request->status);
        }

        
        $tasks = $query->orderBy('due_date')->get();

        return view('tasks.index', compact('tasks', 'filter'));

    }

    //show the add task form
    public function create(){
        return view('tasks.create');
    }

    //save a new task
    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:task,reminder',
            'category' => 'nullable|string|max:255',
            'due_date' => 'required|date',
            'due_time' => 'nullable',
            'priority' => 'required|in:low,medium,high',
        ]);

        auth()->user()->tasks()->create($validated);
        
        return redirect('/tasks')->with('success', 'Task added successfully!');

       
    }

    //show the edit task form
    public function edit($id){
        $task = auth()->user()->tasks()->findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    //update an existing task
    public function update(Request $request, $id){
        $task = auth()->user()->tasks()->findOrFail($id);

        $validated = $request->validate([
            'title'=> 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:task,reminder',
            'category' => 'nullable|string|max:255',
            'due_date' => 'required|date',
            'due_time' => 'nullable',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task->update($validated);

        return redirect('/tasks')->with('success', 'Task updated successfully!');
    }

    //delete
    public function destroy($id){
        $task = auth()->user()->tasks()->findOrFail($id);

        $task->delete();

        return redirect('/tasks')->with('success', 'Task deleted succeessfully!');
    }

    //change task status
    public function toggleStatus($id){
        $task = auth()->user()->tasks->findOrFail($id);

        if($task->status == 'pending'){
            $task->status = 'completed';
        } else {
            $task->status = 'pending';
        }

        $task->save();

        return redirect('/tasks')->with('success', 'Task status updated');

    }
}
