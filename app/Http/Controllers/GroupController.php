<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
class GroupController extends Controller
{
   
    public function index()
    {
        $groups = Auth::user()->groups;
        return view('group-list', compact('groups'));
    }


    public function create()
    {
        return view('create-group');
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $group = Group::create([
            'name' => $request->name,
            'description' => $request->description,
            'invite_code' => Str::random(10),
        ]);

  
        $group->users()->attach(Auth::id(), ['role' => 'creator']);


        $inviteLink = url('/groups/join/' . $group->invite_code);

        return view('group-invite', compact('group', 'inviteLink'));
    }

    public function show(Group $group)
    {
     
        if (!$group->users()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'You do not have access to this group.');
        }
        

        $leaderboard = DB::table('streaks')
            ->select('user_id', DB::raw('SUM(points) as total_points'))
            ->where('group_id', $group->id)
            ->groupBy('user_id')
            ->orderByDesc('total_points')
            ->limit(10)
            ->get();
            
        
        foreach ($leaderboard as $entry) {
            $entry->user = \App\Models\User::find($entry->user_id);
        }
        
        return view('groups.show', compact('group', 'leaderboard'));
    }

  
    public function edit(Group $group)
    {
    
        if (!$group->users()->where('user_id', Auth::id())->where('role', 'creator')->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'Only the group creator can edit group details.');
        }

        return view('edit-group', compact('group'));
    }


    public function update(Request $request, Group $group)
    {
     
        if (!$group->users()->where('user_id', Auth::id())->where('role', 'creator')->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'Only the group creator can edit group details.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $group->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('groups.show', $group)
            ->with('success', 'Group details updated successfully.');
    }

   
    public function destroy(Group $group)
    {
    
        if (!$group->users()->where('user_id', Auth::id())->where('role', 'creator')->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'Only the group creator can delete the group.');
        }

        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', 'Group deleted successfully.');
    }

   
    public function join($inviteCode)
    {
        $group = Group::where('invite_code', $inviteCode)->first();

        if (!$group) {
            return redirect()->route('groups.index')
                ->with('error', 'Invalid invite code.');
        }

       
        if ($group->users()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('groups.show', $group)
                ->with('info', 'You are already a member of this group.');
        }

        $group->users()->attach(Auth::id(), ['role' => 'member']);

        return redirect()->route('groups.show', $group)
            ->with('success', 'You have successfully joined the group!');
    }

 
    public function leaderboard(Group $group)
    {

        if (!$group->users()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'You do not have access to this group.');
        }

        $leaderboard = $group->users()
            ->withCount(['completedTodos as score' => function ($query) use ($group) {
                $query->where('group_id', $group->id);
            }])
            ->orderByDesc('score')
            ->get()
            ->map(function ($user) {
           
                $user->trend = rand(-1, 1); 
                return $user;
            });

        return view('group-leaderboard', compact('group', 'leaderboard'));
    }


    public function regenerateInviteCode(Group $group)
    {
      
        if (!$group->users()->where('user_id', Auth::id())->where('role', 'creator')->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'Only the group creator can regenerate the invite code.');
        }

        $group->update([
            'invite_code' => Str::random(10),
        ]);

        $inviteLink = url('/groups/join/' . $group->invite_code);

        return view('group-invite', compact('group', 'inviteLink'));
    }
}