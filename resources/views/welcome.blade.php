<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <title>Oneplus</title>
  <link rel="stylesheet" href = "{{ asset('css/home.css') }}">
  
</head>
<body>
  <div class="header">
    <div class="logo">
       <img src="{{ asset('storage/photos/real_logo.png') }}" alt="Logo">
    </div>
    <div class="nav-buttons">
      <button class="btn-contact" href="#">contact us</button>
      <button class="btn-signup" onclick="window.location.href='/register';">Sign Up</button><button class="btn-login">log in</button>
    </div>
  </div>

  <div class="hero">
    <h1>get your work done.</h1>
    <button class="cta-button" onclick="window.location.href='/login';">let’s go (for free!)</button>
  </div>

  <div class="orb"></div>
</body>
</html>
