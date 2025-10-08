<?php

namespace App\Services;

use App\Models\Streak;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class StreakService
{
    public function addStreak($userId, $type, $description, $groupId = null, $points = 1)
    {
        try {
            DB::beginTransaction();

            $streak = Streak::create([
                'user_id' => $userId,
                'type' => $type,
                'description' => $description,
                'group_id' => $groupId,
                'points' => $points,
                'earned_date' => now()
            ]);

            $this->updateUserStreakStats($userId);
            DB::commit();

            Log::info('Streak added successfully', [
                'streak_id' => $streak->id,
                'user_id' => $userId,
                'type' => $type,
                'points' => $points
            ]);

            return $streak;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to add streak', [
                'user_id' => $userId,
                'type' => $type,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getUserStats($userId)
    {
        try {
            $user = User::find($userId);
            
            if (!$user) {
                return [
                    'total_points' => 0,
                    'current_streak' => 0,
                    'max_streak' => 0,
                    'today_streaks' => 0
                ];
            }
            
            return [
                'total_points' => $user->total_points ?? 0,
                'current_streak' => $user->current_streak ?? 0,
                'max_streak' => $user->max_streak ?? 0,
                'today_streaks' => Streak::where('user_id', $userId)
                    ->whereDate('earned_date', today())
                    ->count()
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get user stats', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'total_points' => 0,
                'current_streak' => 0,
                'max_streak' => 0,
                'today_streaks' => 0
            ];
        }
    }

    private function updateUserStreakStats($userId)
    {
        try {
            $user = User::findOrFail($userId);
            
            $totalPoints = Streak::where('user_id', $userId)->sum('points');
            $currentStreak = $this->calculateCurrentStreak($userId);
            $maxStreak = $this->calculateMaxStreak($userId);
            
            $user->update([
                'total_points' => $totalPoints,
                'current_streak' => $currentStreak,
                'max_streak' => max($maxStreak, $user->max_streak ?? 0)
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update user streak stats', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function calculateCurrentStreak($userId)
    {
        $streaks = Streak::where('user_id', $userId)
            ->orderBy('earned_date', 'desc')
            ->get()
            ->groupBy(function($streak) {
                return Carbon::parse($streak->earned_date)->format('Y-m-d');
            });

        $currentStreak = 0;
        $today = Carbon::today();
        $checkDate = $today->copy();

        while ($streaks->has($checkDate->format('Y-m-d'))) {
            $currentStreak++;
            $checkDate->subDay();
        }

        if ($currentStreak === 0 && $streaks->has($today->copy()->subDay()->format('Y-m-d'))) {
            $checkDate = $today->copy()->subDay();
            while ($streaks->has($checkDate->format('Y-m-d'))) {
                $currentStreak++;
                $checkDate->subDay();
            }
        }

        return $currentStreak;
    }

    private function calculateMaxStreak($userId)
    {
        $streaks = Streak::where('user_id', $userId)
            ->orderBy('earned_date', 'asc')
            ->get()
            ->groupBy(function($streak) {
                return Carbon::parse($streak->earned_date)->format('Y-m-d');
            });

        $maxStreak = 0;
        $currentStreak = 0;
        $previousDate = null;

        foreach ($streaks->keys() as $dateString) {
            $currentDate = Carbon::parse($dateString);
            
            if ($previousDate === null || $currentDate->diffInDays($previousDate) === 1) {
                $currentStreak++;
                $maxStreak = max($maxStreak, $currentStreak);
            } else {
                $currentStreak = 1;
            }
            
            $previousDate = $currentDate;
        }

        return $maxStreak;
    }
}