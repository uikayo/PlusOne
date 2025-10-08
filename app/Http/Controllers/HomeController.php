<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StreakService;
use App\Models\Streak;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected $streakService;

    public function __construct(StreakService $streakService)
    {
        $this->streakService = $streakService;
    }

    public function homePage()
    {

        $user = Auth::user();
        
   
        $stats = $this->streakService->getUserStats($user->id);
        
        
        $recentStreaks = Streak::where('user_id', $user->id)
            ->orderBy('earned_date', 'desc')
            ->take(5)
            ->get();
            

        $groups = $user->groups()
            ->withCount(['users', 'todos', 'notes'])
            ->get();
        
        return view('homePage', compact('user', 'stats', 'recentStreaks', 'groups'));
    }
}