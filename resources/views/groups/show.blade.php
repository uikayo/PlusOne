<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $group->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ffeaa7, #fab1a0);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.9);
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .group-info h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 5px;
        }

        .group-info p {
            color: #666;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff9a9e, #ff6b9d);
            color: white;
        }

        .btn-secondary {
            background: rgba(255,255,255,0.8);
            color: #333;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .section {
            background: rgba(255,255,255,0.9);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .add-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ff9a9e;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
              display: flex;              
             align-items: center;         
               justify-content: center;
        }

        .add-btn:hover {
            transform: scale(1.1);
        }

        .item-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            transition: background 0.3s;
        }

        .item:hover {
            background: rgba(255,154,158,0.1);
        }

        .item-content {
            flex: 1;
        }

        .item-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .item-meta {
            font-size: 14px;
            color: #666;
        }

        .item-status {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .leaderboard-preview {
            grid-column: span 2;
        }

        .leaderboard-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .rank {
            font-size: 18px;
            font-weight: 700;
            margin-right: 15px;
            min-width: 30px;
        }

        .user-avatar {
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

        .user-info {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: #333;
        }

        .user-points {
            font-size: 18px;
            font-weight: 700;
            color: #ff9a9e;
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

            <a href="{{ route('groups.index') }}" class="nav-item active">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Group
            </a>
            
            <a href="{{ route('streaks.stats') }}" class="nav-item">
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
            <div class="group-info">
                <h1>{{ $group->name }}</h1>
                <p>{{ $group->users->count() }} members</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('leaderboard.show', $group) }}" class="btn btn-primary">
                    🏆 View Leaderboard
                </a>
                <a href="{{ route('groups.edit', $group) }}" class="btn btn-secondary">
                    ⚙️ Settings
                </a>
            </div>
        </div>

        <div class="content-grid">
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">To-do List</h2>
                    <a href="{{ route('todos.create', ['group_id' => $group->id]) }}" class="add-btn">+</a>
                </div>
                <div class="item-list">
                    @forelse($group->todos()->latest()->take(5)->get() as $todo)
                    <div class="item">
                        <div class="item-content">
                            <div class="item-title">{{ $todo->title }}</div>
                            <div class="item-meta">by {{ $todo->user->name }}</div>
                        </div>
                        <div class="item-status {{ $todo->is_completed ? 'status-completed' : 'status-pending' }}">
                            {{ $todo->is_completed ? 'Completed' : 'Pending' }}
                        </div>
                    </div>
                    @empty
                    <p style="text-align: center; color: #666; padding: 40px;">No todos yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Notes Section -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Notes</h2>
                    <a href="{{ route('notes.create', ['group_id' => $group->id]) }}" class="add-btn">+</a>
                </div>
                <div class="item-list">
                    @forelse($group->notes()->latest()->take(5)->get() as $note)
                    <div class="item">
                        <div class="item-content">
                            <div class="item-title">{{ $note->title }}</div>
                            <div class="item-meta">by {{ $note->user->name }}</div>
                        </div>
                    </div>
                    @empty
                    <p style="text-align: center; color: #666; padding: 40px;">No notes yet</p>
                    @endforelse
                </div>
            </div>


            <div class="section leaderboard-preview">
                <div class="section-header">
                    <h2 class="section-title">🏆 Group Leaderboard</h2>
                    <a href="{{ route('leaderboard.show', $group) }}" class="btn btn-secondary">View All</a>
                </div>
                <div class="item-list">
                    @forelse($leaderboard as $index => $leader)
                    <div class="leaderboard-item">
                        <div class="rank">{{ $index + 1 }}.</div>
                        <div class="user-avatar">
                            {{ strtoupper(substr($leader->user->name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <div class="user-name">
                                {{ $leader->user->name }}
                                @if($leader->user_id === auth()->id())
                                    <span style="color: #ff9a9e;">(You)</span>
                                @endif
                            </div>
                        </div>
                        <div class="user-points">[{{ $leader->total_points }}]</div>
                    </div>
                    @empty
                    <p style="text-align: center; color: #666; padding: 40px;">No activity yet</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</body>
</html>