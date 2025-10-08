<?php

namespace App\Http\Controllers;

use App\Services\StreakService;
use App\Http\Controllers\Controller;
use App\Models\ToDoList;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ToDoController extends Controller
{
    protected $streakService;

    public function __construct(StreakService $streakService)
    {
        $this->streakService = $streakService;
    }

   
    public function index()
    {
        $todos = ToDoList::where('user_id', Auth::id())
            ->with('group')
            ->latest()
            ->get();
            
        $groups = Auth::user()->groups;
        
        return view('todos.index', compact('todos', 'groups'));
    }

    public function create()
    {
        $groups = Auth::user()->groups;
        return view('todos.create', compact('groups'));
    }

 
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'group_id' => 'nullable|exists:groups,id'
        ]);

        $todoData = [
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
            'is_done' => false, 
        ];

        if ($request->group_id) {
            $group = Group::findOrFail($request->group_id);
            if (!$group->users()->where('user_id', Auth::id())->exists()) {
                return redirect()->route('todos.index')
                    ->with('error', 'You do not have access to this group.');
            }
            $todoData['group_id'] = $request->group_id;
        }

        $todo = ToDoList::create($todoData);

   
        $this->streakService->addStreak(
            Auth::id(),
            'todo',
            'Created todo: ' . $request->title,
            $request->group_id
        );

        return redirect()->route('todos.index')
            ->with('success', 'Todo created successfully! +1 Streak!');
    }

    
    public function show(ToDoList $todo)
    {
      
        if ($todo->user_id !== Auth::id() && 
            (!$todo->group_id || !Auth::user()->groups()->where('groups.id', $todo->group_id)->exists())) {
            abort(403, 'Unauthorized access to this todo.');
        }

        return view('todos.show', compact('todo'));
    }

    
    public function edit(ToDoList $todo)
    {

        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this todo.');
        }

        $groups = Auth::user()->groups;
        return view('todos.edit', compact('todo', 'groups'));
    }


    public function update(Request $request, ToDoList $todo)
    {

        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this todo.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'group_id' => 'nullable|exists:groups,id'
        ]);

        $updateData = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->group_id) {
            $group = Group::findOrFail($request->group_id);
            if (!$group->users()->where('user_id', Auth::id())->exists()) {
                return redirect()->route('todos.index')
                    ->with('error', 'You do not have access to this group.');
            }
            $updateData['group_id'] = $request->group_id;
        } else {
            $updateData['group_id'] = null;
        }

        $todo->update($updateData);

        return redirect()->route('todos.index')
            ->with('success', 'Todo updated successfully!');
    }

   
    public function toggle(ToDoList $todo)
    {
       
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this todo.');
        }

        $todo->update(['is_done' => !$todo->is_done]); // Use is_done instead of is_completed

        if ($todo->is_done) {
  
            $this->streakService->addStreak(
                Auth::id(),
                'todo',
                'Completed todo: ' . $todo->title,
                $todo->group_id
            );

            return redirect()->back()->with('success', 'Todo completed! +1 Streak!');
        }

        return redirect()->back()->with('success', 'Todo updated!');
    }

   
    public function destroy(ToDoList $todo)
    {
     
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this todo.');
        }

        $todo->delete();

        return redirect()->route('todos.index')
            ->with('success', 'Todo deleted successfully!');
    }
}