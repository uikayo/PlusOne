<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Group - {{ $group->name }}</title>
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

        .back-button {
            background: none;
            border: none;
            color: #333;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 8px 15px;
            border-radius: 10px;
            transition: background-color 0.2s;
        }

        .back-button:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Form Container */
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

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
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
            text-decoration: none;
            display: inline-block;
        }

        .form-button:hover {
            background-color: #f5d6a8;
        }

        .form-button.primary {
            background-color: #4ecdc4;
            color: white;
        }

        .form-button.primary:hover {
            background-color: #45b7b8;
        }

        .form-button.danger {
            background-color: #ff6b6b;
            color: white;
        }

        .form-button.danger:hover {
            background-color: #ff5252;
        }

        /* Group Settings */
        .settings-section-content {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .settings-title {
            font-size: 20px;
            margin-bottom: 15px;
            color: #333;
        }

        .settings-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .settings-item:last-child {
            border-bottom: none;
        }

        .settings-label {
            font-size: 16px;
            color: #333;
        }

        .settings-value {
            font-size: 14px;
            color: #666;
            background-color: rgba(255, 255, 255, 0.5);
            padding: 5px 10px;
            border-radius: 10px;
        }

        .invite-code {
            font-family: monospace;
            font-weight: bold;
        }

        /* Error Messages */
        .error-message {
            background-color: #ff6b6b;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .success-message {
            background-color: #4ecdc4;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
            }
            
            .profile-name {
                display: none;
            }
            
            .nav-item {
                justify-content: center;
            }
            
            .nav-icon {
                margin-right: 0;
            }
            
            .form-container {
                margin: 20px;
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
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

        <a href="{{ route('todos') }}" class="nav-item">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Group
            </h1>
            <a href="{{ route('groups.show', $group) }}" class="back-button">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Back
            </a>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-message">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <!-- Basic Group Information -->
            <form action="{{ route('groups.update', $group) }}" method="POST">
                @csrf
                @method('PUT')
                
                <h2 class="form-title">Group Information</h2>
                
                <div class="form-group">
                    <label for="name" class="form-label">Group name</label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $group->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea">{{ old('description', $group->description) }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('groups.show', $group) }}" class="form-button">Cancel</a>
                    <button type="submit" class="form-button primary">Update Group</button>
                </div>
            </form>

            <!-- Group Settings -->
            <div class="settings-section-content">
                <h3 class="settings-title">Group Settings</h3>
                
                <div class="settings-item">
                    <span class="settings-label">Group ID</span>
                    <span class="settings-value">#{{ $group->id }}</span>
                </div>
                
                <div class="settings-item">
                    <span class="settings-label">Created</span>
                    <span class="settings-value">{{ $group->created_at->format('M d, Y') }}</span>
                </div>
                
                <div class="settings-item">
                    <span class="settings-label">Members</span>
                    <span class="settings-value">{{ $group->users->count() }} member(s)</span>
                </div>
                
                <div class="settings-item">
                    <span class="settings-label">Invite Code</span>
                    <span class="settings-value invite-code">{{ $group->invite_code }}</span>
                </div>
            </div>

            <!-- Invite Management -->
            <div class="settings-section-content">
                <h3 class="settings-title">Invite Management</h3>
                
                <div class="settings-item">
                    <span class="settings-label">Current Invite Link</span>
                    <input type="text" class="form-input" value="{{ url('/groups/join/' . $group->invite_code) }}" readonly onclick="this.select()">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="form-button" onclick="copyInviteLink()">Copy Invite Link</button>
                    <form action="{{ route('groups.regenerateInvite', $group) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="form-button" onclick="return confirm('Are you sure? This will invalidate the current invite link.')">Regenerate Code</button>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="settings-section-content">
                <h3 class="settings-title" style="color: #ff6b6b;">Danger Zone</h3>
                
                <div class="settings-item">
                    <div>
                        <span class="settings-label">Delete Group</span>
                        <p style="font-size: 14px; color: #666; margin-top: 5px;">
                            This action cannot be undone. All group data including todos and notes will be permanently deleted.
                        </p>
                    </div>
                    <form action="{{ route('groups.destroy', $group) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="form-button danger" onclick="return confirm('Are you sure you want to delete this group? This action cannot be undone.')">Delete Group</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyInviteLink() {
            const inviteInput = document.querySelector('input[readonly]');
            inviteInput.select();
            inviteInput.setSelectionRange(0, 99999); // For mobile devices
            
            try {
                document.execCommand('copy');
                alert('Invite link copied to clipboard!');
            } catch (err) {
                console.error('Failed to copy: ', err);
                alert('Failed to copy invite link. Please copy manually.');
            }
        }
    </script>
</body>
</html>