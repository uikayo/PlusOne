<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <title>Register</title>
</head>
<body>

    @if ($errors->any())
    <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border: 1px solid #f5c6cb; border-radius: 4px;">
        <strong>Terjadi kesalahan:</strong>
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="container">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required>

        <label for="name">Name</label>
        <input id="name" type="text" name="name" required autofocus>

        <label for="DoB">Date of Birth</label>
        <input type="date" name="DoB" required>

        <label for="gender">Gender</label>
        <select name="gender" required>
            <option value="">-- Choose Gender --</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>

        <label for="password">Password</label>
        <input type="password" name="password" required>

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <input type="submit" value="Register">
    </div>
</form>

</body>
</html>
