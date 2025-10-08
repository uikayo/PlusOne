<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Streaks Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e8b4cb, #f5f1eb);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background-color: #b8d4e3;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .profile-section {
            display: flex;
            align-items: center;
            padding: 0 20px 30px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b9d, #4ecdc4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
            margin-right: 15px;
        }

        .profile-text {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
            margin-bottom: 5px;
        }

        .nav-item:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .nav-item.active {
            background-color: rgba(255,255,255,0.2);
            font-weight: 600;
        }

        .nav-icon {
            width: 24px;
            height: 24px;
            margin-right: 15px;
            stroke-width: 2;
        }

        .settings-section {
            margin-top: auto;
            padding-top: 20px;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }

        .try-button {
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }

        .try-button:hover {
            transform: translateY(-2px);
        }

        /* Streak Content Styles */
        .streaks-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .streak-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background-color: rgba(255,255,255,0.7);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            color: #ff9a9e;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            color: #666;
            font-weight: 600;
        }

        .recent-activities {
            background-color: rgba(255,255,255,0.7);
            border-radius: 20px;
            padding: 25px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            transition: background 0.3s;
        }

        .activity-item:hover {
            background: rgba(255,154,158,0.1);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-weight: bold;
        }

        .activity-icon.todo {
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
        }

        .activity-icon.note {
            background: linear-gradient(135deg, #ff9a9e, #ff6b9d);
        }

        .activity-details {
            flex: 1;
        }

        .activity-description {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .activity-date {
            font-size: 14px;
            color: #666;
        }

        .activity-points {
            font-size: 18px;
            font-weight: 700;
            color: #ff9a9e;
        }

        .groups-section {
            background-color: rgba(255,255,255,0.7);
            border-radius: 20px;
            padding: 25px;
        }

        .groups-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .group-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .group-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .group-name {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .group-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #666;
            font-size: 14px;
        }

        .group-actions {
            display: flex;
            justify-content: space-between;
        }

        .group-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-view {
            background: #f1f1f1;
            color: #333;
        }

        .btn-leaderboard {
            background: linear-gradient(135deg, #ff9a9e, #ff6b9d);
            color: white;
        }

        .empty-state {
            background-color: rgba(255,255,255,0.3);
            border-radius: 20px;
            padding: 60px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            margin: 0 auto;
        }

        .empty-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 24px;
            font-weight: 600;
            color: #666;
            margin-bottom: 10px;
        }

        .empty-subtitle {
            font-size: 16px;
            color: #888;
            margin-bottom: 30px;
        }

        .start-button {
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }

        .start-button:hover {
            transform: translateY(-2px);
        }

        .total-streaks {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #ff9a9e, #fecfef);
            color: #333;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }
            
            body {
                flex-direction: column;
            }
            
            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="profile-section">
            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <span class="profile-text">{{ auth()->user()->name }}</span>
        </div>

        <nav>
            <a href="{{ route('homePage') }}" class="nav-item active">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Home
            </a>

            <a href="{{ route('todos.index') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                To-do list
            </a>

            <a href="{{ route('notes.index') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Notes
            </a>

            <a href="{{ route('groups.index') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Group List
            </a>
        </nav>

        <div class="settings-section">
            <a href="{{ route('streaks.stats') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Streak Stats
            </a>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="page-title">Your Streaks</h1>
            <a href="{{ route('streaks.stats') }}" class="try-button">View Detailed Stats</a>
        </div>

        <div class="streaks-container">
            @if(isset($stats) && $stats['total_points'] > 0)
                <!-- Streak Stats -->
                <div class="streak-stats">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['current_streak'] ?? 0 }}</div>
                        <div class="stat-label">Current Streak</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_points'] ?? 0 }}</div>
                        <div class="stat-label">Total Points</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['today_activities'] ?? 0 }}</div>
                        <div class="stat-label">Today's Activities</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['this_week_activities'] ?? 0 }}</div>
                        <div class="stat-label">This Week</div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="recent-activities">
                    <h2 class="section-title">Recent Activities</h2>
                    @if(isset($recentStreaks) && $recentStreaks->count() > 0)
                        @foreach($recentStreaks as $streak)
                            <div class="activity-item">
                                <div class="activity-icon {{ $streak->type }}">
                                    @if($streak->type === 'todo')
                                        ✓
                                    @else
                                        📝
                                    @endif
                                </div>
                                <div class="activity-details">
                                    <div class="activity-description">{{ $streak->description }}</div>
                                    <div class="activity-date">{{ $streak->earned_date->format('M d, Y') }}</div>
                                </div>
                                <div class="activity-points">+{{ $streak->points }}</div>
                            </div>
                        @endforeach
                    @else
                        <p style="text-align: center; padding: 20px; color: #666;">No recent activities found.</p>
                    @endif
                </div>

                <!-- Groups Section -->
                @if(isset($groups) && $groups->count() > 0)
                    <div class="groups-section">
                        <h2 class="section-title">Your Groups</h2>
                        <div class="groups-grid">
                            @foreach($groups as $group)
                                <div class="group-card">
                                    <div class="group-name">{{ $group->name }}</div>
                                    <div class="group-meta">
                                        <span>{{ $group->users_count }} members</span>
                                        <span>{{ $group->todos_count }} todos</span>
                                        <span>{{ $group->notes_count }} notes</span>
                                    </div>
                                    <div class="group-actions">
                                        <a href="{{ route('groups.show', $group) }}" class="group-btn btn-view">View</a>
                                        <a href="{{ route('leaderboard.show', $group) }}" class="group-btn btn-leaderboard">Leaderboard</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">🔥</div>
                    <h2 class="empty-title">No streaks yet</h2>
                    <p class="empty-subtitle">Start your first streak by joining a group or creating a new habit!</p>
                    <a href="{{ route('todos.create') }}" class="start-button">Start Your First Streak</a>
                </div>
            @endif
        </div>

        <div class="total-streaks">
            Total Streaks: {{ $stats['total_points'] ?? 0 }}
        </div>
    </div>
</body>
</html>