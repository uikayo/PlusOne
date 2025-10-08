<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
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

        .settings-section {
            margin-top: auto;
            padding-top: 20px;
        }

        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        
        .header {
            background-color: #ff9a9e;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .header-button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }

        /* Notes Container */
        .notes-container {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .notes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .note-card {
            background-color: rgba(255,255,255,0.8);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            cursor: pointer;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            position: relative;
        }

        .note-card:hover {
            transform: translateY(-5px);
        }

        .note-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .note-content {
            font-size: 14px;
            color: #666;
            flex: 1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            margin-bottom: 15px;
        }

        .note-meta {
            margin-top: auto;
        }

        .note-group {
            font-size: 12px;
            color: #ff9a9e;
            font-weight: 600;
            background-color: rgba(255, 154, 158, 0.1);
            padding: 2px 8px;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .note-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #999;
        }

        .note-creator {
            color: #666;
        }

        .note-date {
            color: #999;
        }

        .note-editor {
            font-size: 11px;
            color: #4ecdc4;
            margin-top: 3px;
            font-style: italic;
        }

        .collaborative-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #4ecdc4;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 8px;
            font-weight: 600;
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            text-align: center;
            padding: 40px;
        }

        .empty-icon {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 20px;
            color: #666;
            margin-bottom: 10px;
        }

        .empty-subtitle {
            font-size: 14px;
            color: #999;
            max-width: 300px;
            margin: 0 auto;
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
            color: white;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .add-button:hover {
            transform: translateY(-3px);
        }

        /* Success/Error Messages */
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .success-message {
            background-color: #4ecdc4;
            color: white;
        }

        .error-message {
            background-color: #ff4757;
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            
            .nav-item {
                font-size: 10px;
            }

            .notes-grid {
                grid-template-columns: 1fr;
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
        </div>

        <nav>
            <a href="{{ route('homePage') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Home
            </a>

            <a href="{{ route('todos') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                To-do
            </a>

            <a href="{{ route('notes.index') }}" class="nav-item active">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Notes
            </a>

            <a href="{{ route('menuPage') }}" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Group
            </a>
        </nav>

        <div class="settings-section">
            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Setting
            </a>
        </div>
    </div>

   
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">collaborative notes</h1>
            <div class="header-actions">
                <button class="header-button">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="message success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="message error-message">
                {{ session('error') }}
            </div>
        @endif

        <div class="notes-container">
            @if($notes->count() > 0)
                <div class="notes-grid">
                    @foreach($notes as $note)
                        <a href="{{ route('notes.edit', $note) }}" class="note-card">
                            <div class="collaborative-badge">SHARED</div>
                            
                            <div class="note-title">{{ $note->title }}</div>
                            <div class="note-content">{{ Str::limit(strip_tags($note->content), 120) }}</div>
                            
                            <div class="note-meta">
                                <div class="note-group">{{ $note->group->name ?? 'Unknown Group' }}</div>
                                
                                <div class="note-info">
                                    <div class="note-creator">Created by {{ $note->user->name }}</div>
                                    <div class="note-date">{{ $note->updated_at->format('M d, Y') }}</div>
                                </div>
                                
                                @if($note->last_edited_by && $note->last_edited_by !== $note->user_id)
                                    <div class="note-editor">
                                        Last edited by {{ $note->lastEditedBy->name ?? 'Unknown' }}
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">📝</div>
                    <h2 class="empty-title">No collaborative notes yet</h2>
                    <p class="empty-subtitle">Create your first group note that all members can edit and collaborate on</p>
                </div>
            @endif
        </div>

        <a href="{{ route('notes.create') }}" class="add-button">+</a>
    </div>
</body>
</html>