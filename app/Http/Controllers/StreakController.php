<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use App\Models\User;
use App\Services\StreakService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class StreakController extends Controller
{
    protected $streakService;

    public function __construct(StreakService $streakService)
    {
        $this->streakService = $streakService;
    }

    public function userStats(Request $request)
    {
        $user = Auth::user();
        $period = $request->input('period', 'all');
        
       
        $stats = $this->streakService->getUserStats($user->id);
        
    
        $activitiesQuery = Streak::where('user_id', $user->id);
        
        if ($period === 'month') {
            $activitiesQuery->whereMonth('earned_date', Carbon::now()->month)
                           ->whereYear('earned_date', Carbon::now()->year);
        } elseif ($period === 'year') {
            $activitiesQuery->whereYear('earned_date', Carbon::now()->year);
        }
        
        $stats['activities'] = $activitiesQuery->orderBy('earned_date', 'desc')
                                             ->take(10)
                                             ->get();
        
      
        $stats['todo_count'] = Streak::where('user_id', $user->id)
                                   ->where('type', 'todo')
                                   ->count();
                                   
        $stats['note_count'] = Streak::where('user_id', $user->id)
                                   ->where('type', 'note')
                                   ->count();
        
      
        $monthlyData = [];
        if ($period === 'year' || $period === 'all') {
            for ($i = 1; $i <= 12; $i++) {
                $monthlyData[$i] = Streak::where('user_id', $user->id)
                                       ->whereMonth('earned_date', $i)
                                       ->whereYear('earned_date', Carbon::now()->year)
                                       ->count();
            }
        }
        
      
        $userSummary = new \stdClass();
        $userSummary->id = $user->id;
        
       
        if (Schema::hasColumn('users', 'current_streak')) {
            $userSummary->current_streak = $user->current_streak ?? 0;
            $userSummary->max_streak = $user->max_streak ?? 0;
        } else {
           
            $userSummary->current_streak = $this->streakService->calculateStreak($user->id);
            $userSummary->max_streak = $userSummary->current_streak; // For now, set max to current
        }
        
       
        $userSummary->current_month_streaks = Streak::where('user_id', $user->id)
                                                  ->whereMonth('earned_date', Carbon::now()->month)
                                                  ->whereYear('earned_date', Carbon::now()->year)
                                                  ->count();
        
        return view('streaks.user-stats', compact('stats', 'period', 'monthlyData', 'userSummary'));
    }
}