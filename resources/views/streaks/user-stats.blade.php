<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Streak Stats</title>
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

        .sidebar {
            width: 80px;
            background-color: #b8d4e3;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .profile-section {
            display: flex;
            justify-content: center;
            padding: 0 0 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b9d, #4ecdc4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px 0;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
            margin-bottom: 5px;
            font-size: 12px;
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
            margin-bottom: 5px;
            stroke-width: 2;
        }

        .main-content {
            flex: 1;
            padding: 30px;
        }

        .header {
            background: rgba(255,255,255,0.9);
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255,255,255,0.9);
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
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

        .period-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .period-tab {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            background: rgba(255,255,255,0.7);
            color: #333;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .period-tab.active {
            background: #ff9a9e;
            color: white;
        }

        .activity-section {
            background: rgba(255,255,255,0.9);
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 30px;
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
            border-bottom: 1px solid #eee;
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

        .chart-container {
            background: rgba(255,255,255,0.9);
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .monthly-chart {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .month-bar {
            background: #ff9a9e;
            border-radius: 5px;
            min-height: 20px;
            display: flex;
            align-items: end;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: 600;
            padding: 5px;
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
        </div>

        <nav>
            <a href="{{ route('homePage') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Home
            </a>

            <a href="{{ route('todos.index') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                To-do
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
                Group
            </a>

            <a href="{{ route('streaks.stats') }}" class="nav-item active">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Stats
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>My Streak Statistics</h1>
            <p>Track your productivity and achievements</p>
        </div>

        <!-- Period Tabs -->
        <div class="period-tabs">
            <a href="{{ route('streaks.stats', ['period' => 'all']) }}" 
               class="period-tab {{ request('period', 'all') === 'all' ? 'active' : '' }}">All Time</a>
            <a href="{{ route('streaks.stats', ['period' => 'month']) }}" 
               class="period-tab {{ request('period') === 'month' ? 'active' : '' }}">This Month</a>
            <a href="{{ route('streaks.stats', ['period' => 'year']) }}" 
               class="period-tab {{ request('period') === 'year' ? 'active' : '' }}">This Year</a>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total_points'] }}</div>
                <div class="stat-label">Total Streaks</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['todo_count'] }}</div>
                <div class="stat-label">Todos Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['note_count'] }}</div>
                <div class="stat-label">Notes Created</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $userSummary->current_month_streaks ?? 0 }}</div>
                <div class="stat-label">This Month</div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="activity-section">
            <h2 class="section-title">Recent Activities</h2>
            @forelse($stats['activities'] as $activity)
            <div class="activity-item">
                <div class="activity-icon {{ $activity->type }}">
                    @if($activity->type === 'todo')
                        ✓
                    @else
                        📝
                    @endif
                </div>
                <div class="activity-details">
                    <div class="activity-description">{{ $activity->description }}</div>
                    <div class="activity-date">{{ $activity->earned_date->format('M d, Y') }}</div>
                </div>
                <div class="activity-points">+{{ $activity->points }}</div>
            </div>
            @empty
            <p style="text-align: center; color: #666; padding: 40px;">No activities yet. Start completing todos and creating notes!</p>
            @endforelse
        </div>

        <!-- Monthly Chart -->
        @if(request('period', 'all') === 'year' || request('period', 'all') === 'all')
        <div class="chart-container">
            <h2 class="section-title">Monthly Progress</h2>
            <div class="monthly-chart">
                @foreach($monthlyData as $month => $count)
                <div class="month-bar" style="height: {{ max(20, $count * 5) }}px;">
                    {{ $count }}
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</body>
</html>