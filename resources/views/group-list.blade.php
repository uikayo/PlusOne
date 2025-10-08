<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 150px;
            background-color: #b8d4e3;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .profile-section {
            display: flex;
            align-items: center;
            padding: 0 15px 20px;
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 10px;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
            margin-bottom: 5px;
        }

        .nav-item:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .nav-item.active {
            background-color: rgba(255,255,255,0.3);
            font-weight: 600;
        }

        .nav-icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
        }

        .settings-section {
            margin-top: auto;
            padding-top: 20px;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, #e8b4cb 0%, #f5e1eb 100%);
        }

        /* Header Styles */
        .header {
            background-color: #e8b4cb;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            color: #333;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .header-icon {
            width: 30px;
            height: 30px;
            margin-right: 10px;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .sort-button {
            background-color: rgba(255, 255, 255, 0.5);
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            color: #333;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .sort-button:hover {
            background-color: rgba(255, 255, 255, 0.7);
        }

        /* Groups Container */
        .groups-container {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        /* Empty State */
        .empty-state {
            background-color: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            max-width: 600px;
            margin: 100px auto;
        }

        .empty-state h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }

        .empty-state p {
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }

        .new-group-button {
            background-color: #f8e3c5;
            border: none;
            border-radius: 20px;
            padding: 12px 25px;
            color: #333;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .new-group-button:hover {
            background-color: #f5d6a8;
        }

        /* Groups Grid */
        .groups-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .group-card {
            background-color: #ff9a9e;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #333;
            transition: transform 0.2s;
        }

        .group-card:hover {
            transform: translateY(-5px);
        }

        .group-icon {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }

        .group-name {
            background-color: #ffd1d1;
            border-radius: 20px;
            padding: 8px 20px;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
        }

        /* Group Detail */
        .group-detail {
            display: flex;
            flex: 1;
        }

        .group-section {
            flex: 1;
            padding: 20px;
            border-right: 1px solid rgba(255, 255, 255, 0.3);
        }

        .section-title {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .task-item {
            background-color: #ff9a9e;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #333;
        }

        .task-checkbox {
            width: 24px;
            height: 24px;
            border-radius: 5px;
            background-color: white;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .task-checkbox.checked {
            background-color: #4ecdc4;
        }

        .task-title {
            font-size: 18px;
            flex: 1;
        }

        .task-completed {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .note-item {
            background-color: #ff9a9e;
            border-radius: 15px;
            padding: 15px;
            text-decoration: none;
            color: #333;
        }

        .note-title {
            font-size: 18px;
        }

        /* Add Button */
        .add-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: #ff9a9e;
            border: none;
            border-radius: 50%;
            color: #333;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .add-button:hover {
            background-color: #ff8589;
        }

        /* New Group Form */
        .form-container {
            background-color: rgba(232, 180, 203, 0.7);
            border-radius: 20px;
            padding: 30px;
            max-width: 800px;
            margin: 50px auto;
        }

        .form-title {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
        }

        .form-textarea {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            min-height: 150px;
            resize: vertical;
        }

        .form-button {
            background-color: #f8e3c5;
            border: none;
            border-radius: 20px;
            padding: 12px 25px;
            color: #333;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            float: right;
        }

        .form-button:hover {
            background-color: #f5d6a8;
        }

        /* Success Message */
        .success-message {
            background-color: rgba(232, 180, 203, 0.7);
            border-radius: 20px;
            padding: 30px;
            max-width: 800px;
            margin: 50px auto;
            text-align: center;
        }

        .success-title {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        .success-subtitle {
            font-size: 18px;
            margin-bottom: 20px;
            color: #555;
        }

        .invite-link {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            margin-bottom: 20px;
            background-color: white;
        }

        .button-row {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Leaderboard */
        .leaderboard {
            padding: 20px;
        }

        .podium {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            margin-bottom: 40px;
            height: 300px;
        }

        .podium-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0 15px;
        }

        .podium-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 10px;
            border: 3px solid #f8e3c5;
        }

        .podium-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .podium-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            text-align: center;
        }

        .podium-position {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .podium-score {
            background-color: #f8e3c5;
            border-radius: 10px;
            padding: 5px 15px;
            font-size: 18px;
            font-weight: 600;
        }

        .podium-block {
            background-color: #f8e3c5;
            border-radius: 10px 10px 0 0;
            width: 120px;
            display: flex;
            justify-content: center;
            align-items: flex-end;
        }

        .first-place {
            height: 180px;
        }

        .second-place {
            height: 140px;
        }

        .third-place {
            height: 100px;
        }

        .leaderboard-list {
            background-color: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            overflow: hidden;
        }

        .leaderboard-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            background-color: #f8e3c5;
            margin-bottom: 10px;
            border-radius: 30px;
        }

        .leaderboard-position {
            font-size: 18px;
            font-weight: bold;
            width: 40px;
        }

        .leaderboard-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
        }

        .leaderboard-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .leaderboard-name {
            font-size: 16px;
            flex: 1;
        }

        .leaderboard-score {
            font-size: 18px;
            font-weight: bold;
            margin-right: 10px;
        }

        .leaderboard-trend {
            font-size: 14px;
            width: 20px;
            text-align: center;
        }

        .trend-up {
            color: #4ecdc4;
        }

        .trend-down {
            color: #ff6b6b;
        }

        .your-position {
            background-color: #ffd1d1;
        }

        .flame-icon {
            width: 24px;
            height: 24px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="profile-section">
            <div class="profile-avatar">
                <img src="" alt="Profile" onerror="this.src='https://via.placeholder.com/50'">
            </div>
            <div class="profile-name">My profile</div>
        </div>

        <a href="{{ route('homePage') }}" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Home
        </a>

        <a href="{{ route('todos.index') }}" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
            To-do list
        </a>

        <a href="{{ route('notes.index') }}" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Notes
        </a>

        <a href="{{ route('groups.index') }}" class="nav-item active">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            Group List
        </a>

        <div class="settings-section">
            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Setting
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">
                <svg class="header-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                Your Groups
            </h1>
            <div class="header-actions">
                @if($groups->count() > 0)
                <button class="sort-button">
                    Sort by ›
                </button>
                @endif
            </div>
        </div>

        <div class="groups-container">
            @if($groups->count() > 0)
                <div class="groups-grid">
                    @foreach($groups as $group)
                        <a href="{{ route('groups.show', $group) }}" class="group-card">
                            <svg class="group-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <div class="group-name">{{ $group->name }}</div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h2>You don't have a group yet.</h2>
                    <p>Make a new group and invite people to join!</p>
                    <a href="{{ route('groups.create') }}" class="new-group-button">New Group</a>
                </div>
            @endif
        </div>

        <a href="{{ route('groups.create') }}" class="add-button">+</a>
    </div>
</body>
</html>