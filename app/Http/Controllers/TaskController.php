<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    public function index()
    {
        $tasks=auth()->user()->tasks;
        return view('index', compact('tasks'));
    }

    public function view(){
        $status = request('status','all');
        $sort = request('sort','desc');
        $sreach = request('search');
$tasks=auth()->user()->tasks()
        ->when($status=='pending',function($query){
            $query->where('is_done',0);
        })
        ->when($sreach,function($query)use($sreach) {
            $query->where('title','like','%'.$sreach.'%');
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
    'user_id' => auth()->id(),
]);
        return redirect('viewall');
    }

    public function done($id){
    $task = auth()->user()->tasks()->findOrFail($id);
        $task->is_done=true;
        $task->save();
        return redirect('viewall');
    }

    public function show($id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);
        return view('extra.view', compact('task'));
    }
     
    public function edit($id){
        $task=auth()->user()->tasks()->findOrFail($id);
        return view('extra.edit', compact('task'));
    }

    public function update($id){
     $task=auth()->user()->tasks()->findOrFail($id);
     $task->title=request('title');
     $task->description=request('description');
     $task->save(); 
             return redirect('viewall');

    }

    public function destroy($id){
        $task=auth()->user()->tasks()->findOrFail($id);
        $task->delete();
        return redirect('viewall');
    }
}
