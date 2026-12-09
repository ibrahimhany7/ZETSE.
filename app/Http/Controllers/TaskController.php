<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks=Task::all();
        return view('index', compact('tasks'));
    }

    public function view(){
        $status = request('status','all');
        $sort = request('sort','desc');
        $tasks=Task::query()
        ->when($status=='pending',function($query){
            $query->where('is_done',0);
        })
        ->when($status=='completed',function($query){
            $query->where('is_done',1);
        })
                ->orderBy('created_at', $sort == 'asc' ? 'asc' : 'desc')

        ->latest()
        ->Get();
        return view('viewall', compact('tasks'));
    }
public function create()
    {
        return view('extra.add_task');
    }
    


public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);

        return redirect('viewall');
    }

    public function done($id){
        $task=Task::findOrFail($id);
        $task->is_done=true;
        $task->save();
        return redirect('viewall');
    }

    public function show($id)
    {
        $task = Task::findOrFail($id);
        return view('extra.view', compact('task'));
    }
     
    public function edit($id){
        $task=Task::findOrFail($id);
        return view('extra.edit', compact('task'));
    }

    public function update($id){
     $task=Task::findOrFail($id);
     $task->title=request('title');
     $task->description=request('description');
     $task->save(); 
             return redirect('viewall');

    }

    public function destroy($id){
        $task=Task::findOrFail($id);
        $task->delete();
        return redirect('viewall');
    }
}
