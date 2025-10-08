<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Dashboard</title>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: linear-gradient(to right, #f5f1eb, #e0f2f1);
            min-height: 100vh;
            color: #333;
        }
        
        .container {
            min-height: 100vh;
            width: 100%;
            padding: 24px;
        }
        
        /* Header styles */
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 32px;
        }
        
        .back-button {
            color: #333;
            text-decoration: none;
            margin-right: 16px;
            display: inline-block;
        }
        
        .back-button:hover {
            color: #666;
        }
        
        .login-status {
            color: #777;
            font-size: 14px;
        }
        
        /* Main content styles */
        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 64px;
        }
        
        .main-heading {
            font-size: 24px;
            font-weight: 500;
            text-align: center;
            margin-bottom: 48px;
            color: #333;
        }
        
        /* Button container */
        .button-container {
            position: relative;
            width: 100%;
            max-width: 500px;
        }
        
        .top-button-row {
            display: flex;
            justify-content: center;
            margin-bottom: 32px;
        }
        
        .bottom-button-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Action button styles */
        .action-button {
            background-color: #f8bbd0;
            border-radius: 50px;
            padding: 24px 32px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            min-width: 120px;
            transition: all 0.2s ease;
        }
        
        .action-button:hover {
            background-color: #f48fb1;
            transform: translateY(-3px);
        }
        
        .button-icon {
            width: 32px;
            height: 32px;
            margin-bottom: 8px;
            color: #333;
        }
        
        .button-text {
            color: #333;
            font-weight: 500;
        }
        
      
        @media (max-width: 600px) {
            .bottom-button-row {
                flex-direction: column;
                gap: 24px;
            }
            
            .action-button {
                min-width: 100px;
                padding: 16px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
     
        <div class="header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                </svg>
            </a>
            <span class="login-status">After Login</span>
        </div>

       
        <div class="main-content">
            <h1 class="main-heading">
                What you want to do today?
            </h1>

       
            <div class="button-container">
      
                <div class="top-button-row">
                    <a href="{{ route('homePage') }}" class="action-button">
                   
                        <svg class="button-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span class="button-text">Home</span>
                    </a>
                </div>

             
                <div class="bottom-button-row">
                    
                    <a href="{{ route('notes.index') }}" class="action-button">
                        
                        <svg class="button-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="button-text">Note</span>
                    </a>

                   
                    <a href="{{ route('todos.index') }}" class="action-button">
                
                        <svg class="button-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span class="button-text">To Do List</span>
                    </a>

                    <a href="{{ route('groups.index') }}" class="action-button">
               
                        <svg class="button-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        <span class="button-text">Group</span>
                    </a>

                </div>
            </div>
        </div>
    </div>
</body>
</html>