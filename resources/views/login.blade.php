<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            flex-direction: column;
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
        }

        .back-button {
            color: #333;
            text-decoration: none;
            font-size: 20px;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .nav-button {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .nav-button.contact {
            background-color: rgba(255,255,255,0.7);
            color: #333;
        }

        .nav-button.signup {
            background-color: rgba(255,255,255,0.7);
            color: #333;
        }

        .nav-button.login {
            background-color: #ff6b9d;
            color: white;
        }

        .nav-button:hover {
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .welcome-text {
            font-size: 24px;
            color: #666;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Login Form */
        .login-container {
            background-color: #b8d4e3;
            border-radius: 20px;
            padding: 40px 30px;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 25px;
            background-color: white;
            font-size: 16px;
            color: #333;
            outline: none;
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(255,107,157,0.2);
        }

        .form-input::placeholder {
            color: #999;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background-color: #d4b896;
            color: #333;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }

        .login-button:hover {
            background-color: #c9a882;
            transform: translateY(-2px);
        }

        /* Register Link */
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .register-link a {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Error Messages */
        .error-message {
            background-color: #ff4757;
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }

        .field-error {
            color: #ff4757;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Success Message */
        .success-message {
            background-color: #4ecdc4;
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .header {
                padding: 15px 20px;
            }
            
            .nav-buttons {
                gap: 5px;
            }
            
            .nav-button {
                padding: 6px 12px;
                font-size: 12px;
            }
            
            .login-container {
                padding: 30px 20px;
                margin: 0 10px;
            }
            
            .welcome-text {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <a href="{{ url()->previous() }}" class="back-button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
            </svg>
        </a>
        
        <div class="nav-buttons">
            <a href="" class="nav-button contact">contact us</a>
            <a href="{{ route('register') }}" class="nav-button signup">sign up</a>
            <a href="{{ route('login') }}" class="nav-button login">log in</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="welcome-text">welcome back!</h1>

        <div class="login-container">
            <!-- Display validation errors -->
            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Display success message -->
            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="login-button">login</button>
            </form>
        </div>

        <div class="register-link">
            Still don't have account? <a href="{{ route('register') }}">Register here</a>
        </div>
    </div>
</body>
</html>