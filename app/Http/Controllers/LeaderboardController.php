<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Streak;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeaderboardController extends Controller
{
    public function show(Group $group, Request $request)
    {
       
        if (!$group->users()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('groups.index')
                ->with('error', 'You do not have access to this group.');
        }
        

        $period = $request->input('period', 'all');
        
  
        $query = DB::table('streaks')
            ->select('user_id', DB::raw('SUM(points) as total_points'))
            ->where('group_id', $group->id);
            
        if ($period === 'month') {
            $query->whereMonth('earned_date', Carbon::now()->month)
                  ->whereYear('earned_date', Carbon::now()->year);
        } elseif ($period === 'year') {
            $query->whereYear('earned_date', Carbon::now()->year);
        }
        
        $leaderboard = $query->groupBy('user_id')
            ->orderByDesc('total_points')
            ->get();
            
        
        foreach ($leaderboard as $entry) {
            $entry->user = User::find($entry->user_id);
        }
        
        return view('leaderboard.show', compact('group', 'leaderboard', 'period'));
    }
}