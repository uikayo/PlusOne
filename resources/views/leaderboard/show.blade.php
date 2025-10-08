<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - {{ $group->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #a8e6cf, #dcedc1);
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            background: rgba(255,255,255,0.9);
            padding: 15px 20px;
            border-radius: 15px;
        }

        .back-button {
            color: #333;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
        }

        .group-name {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .period-selector {
            display: flex;
            gap: 10px;
        }

        .period-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            background: #fff;
            color: #333;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .period-btn.active {
            background: #ff9a9e;
            color: white;
        }

        .podium {
            display: flex;
            justify-content: center;
            align-items: end;
            gap: 20px;
            margin-bottom: 40px;
        }

        .podium-item {
            background: rgba(255,255,255,0.9);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            min-width: 150px;
            position: relative;
        }

        .podium-item.first {
            order: 2;
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            transform: scale(1.1);
        }

        .podium-item.second {
            order: 3;
            background: linear-gradient(135deg, #c0c0c0, #e8e8e8);
        }

        .podium-item.third {
            order: 1;
            background: linear-gradient(135deg, #cd7f32, #daa520);
        }

        .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b9d, #4ecdc4);
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
        }

        .username {
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .rank {
            font-size: 48px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .points {
            font-size: 18px;
            font-weight: 600;
            color: #666;
        }

        .leaderboard-list {
            background: rgba(255,255,255,0.9);
            border-radius: 20px;
            padding: 20px;
        }

        .leaderboard-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            transition: background 0.3s;
        }

        .leaderboard-item:hover {
            background: rgba(255,154,158,0.1);
        }

        .leaderboard-item.current-user {
            background: rgba(255,154,158,0.2);
            border-radius: 10px;
            border: 2px solid #ff9a9e;
        }

        .rank-number {
            font-size: 18px;
            font-weight: 700;
            margin-right: 15px;
            min-width: 30px;
        }

        .user-info {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .small-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b9d, #4ecdc4);
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-points {
            font-size: 18px;
            font-weight: 700;
            color: #ff9a9e;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="{{ route('groups.show', $group) }}" class="back-button">← Leaderboard</a>
        <div class="group-name">{{ $group->name }}</div>
        <div class="period-selector">
            <a href="{{ route('leaderboard.show', ['group' => $group, 'period' => 'all']) }}" 
               class="period-btn {{ $period === 'all' ? 'active' : '' }}">All Time</a>
            <a href="{{ route('leaderboard.show', ['group' => $group, 'period' => 'month']) }}" 
               class="period-btn {{ $period === 'month' ? 'active' : '' }}">This Month</a>
            <a href="{{ route('leaderboard.show', ['group' => $group, 'period' => 'year']) }}" 
               class="period-btn {{ $period === 'year' ? 'active' : '' }}">This Year</a>
        </div>
    </div>

   
    @if($leaderboard->count() >= 3)
    <div class="podium">
        @foreach($leaderboard->take(3) as $index => $leader)
        <div class="podium-item {{ $index === 0 ? 'first' : ($index === 1 ? 'second' : 'third') }}">
            <div class="avatar">
                {{ strtoupper(substr($leader->user->name, 0, 1)) }}
            </div>
            <div class="username">{{ $leader->user->name }}</div>
            <div class="rank">{{ $index + 1 }}</div>
            <div class="points">[{{ $leader->total_points }}]</div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="leaderboard-list">
        @foreach($leaderboard as $index => $leader)
        <div class="leaderboard-item {{ $leader->user_id === auth()->id() ? 'current-user' : '' }}">
            <div class="rank-number">{{ $index + 1 }}.</div>
            <div class="user-info">
                <div class="small-avatar">
                    {{ strtoupper(substr($leader->user->name, 0, 1)) }}
                </div>
                <div>
                    {{ $leader->user->name }}
                    @if($leader->user_id === auth()->id())
                        <span style="color: #ff9a9e; font-weight: 600;">(You)</span>
                    @endif
                </div>
            </div>
            <div class="user-points">[{{ $leader->total_points }}]</div>
        </div>
        @endforeach
    </div>
</body>
</html>