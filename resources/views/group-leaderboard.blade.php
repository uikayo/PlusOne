<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - {{ $group->name }}</title>
    <style>
     
    </style>
</head>
<body>
  
    <div class="sidebar">

    </div>

 
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">
                <svg class="header-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Leaderboard
            </h1>
            <div class="header-actions">
                <div class="profile-name">{{ $group->name }}</div>
            </div>
        </div>

        <div class="leaderboard">
            <!-- Top 3 Podium -->
            <div class="podium">
                @if(count($leaderboard) >= 2)
                <div class="podium-item">
                    <div class="podium-avatar">
                        <img src="{{ asset('images/avatars/' . $leaderboard[1]->user->avatar) }}" alt="{{ $leaderboard[1]->user->name }}" onerror="this.src='https://via.placeholder.com/80'">
                    </div>
                    <div class="podium-name">{{ $leaderboard[1]->user->name }}</div>
                    <div class="podium-position">2</div>
                    <div class="podium-score">[{{ $leaderboard[1]->score }}]</div>
                    <div class="podium-block second-place"></div>
                </div>
                @endif

                @if(count($leaderboard) >= 1)
                <div class="podium-item">
                    <div class="podium-avatar">
                        <img src="{{ asset('images/avatars/' . $leaderboard[0]->user->avatar) }}" alt="{{ $leaderboard[0]->user->name }}" onerror="this.src='https://via.placeholder.com/80'">
                    </div>
                    <div class="podium-name">{{ $leaderboard[0]->user->name }}</div>
                    <div class="podium-position">1</div>
                    <div class="podium-score">[{{ $leaderboard[0]->score }}]</div>
                    <div class="podium-block first-place"></div>
                </div>
                @endif

                @if(count($leaderboard) >= 3)
                <div class="podium-item">
                    <div class="podium-avatar">
                        <img src="{{ asset('images/avatars/' . $leaderboard[2]->user->avatar) }}" alt="{{ $leaderboard[2]->user->name }}" onerror="this.src='https://via.placeholder.com/80'">
                    </div>
                    <div class="podium-name">{{ $leaderboard[2]->user->name }}</div>
                    <div class="podium-position">3</div>
                    <div class="podium-score">[{{ $leaderboard[2]->score }}]</div>
                    <div class="podium-block third-place"></div>
                </div>
                @endif
            </div>

            <!-- Leaderboard List -->
            <div class="leaderboard-list">
                @foreach($leaderboard as $index => $entry)
                    @if($index >= 3)
                        <div class="leaderboard-item {{ $entry->user_id == auth()->id() ? 'your-position' : '' }}">
                            <div class="leaderboard-position">{{ $index + 1 }}.</div>
                            <div class="leaderboard-avatar">
                                <img src="{{ asset('images/avatars/' . $entry->user->avatar) }}" alt="{{ $entry->user->name }}" onerror="this.src='https://via.placeholder.com/40'">
                            </div>
                            <div class="leaderboard-name">
                                {{ $entry->user_id == auth()->id() ? 'Your Position' : $entry->user->name }}
                            </div>
                            <div class="leaderboard-score">[{{ $entry->score }}]</div>
                            <div class="leaderboard-trend {{ $entry->trend > 0 ? 'trend-up' : ($entry->trend < 0 ? 'trend-down' : '') }}">
                                @if($entry->trend > 0)
                                    ▲
                                @elseif($entry->trend < 0)
                                    ▼
                                @endif
                            </div>
                            <img src="" alt="Streak" class="flame-icon" onerror="this.style.display='none'">
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>