<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body style="font-family: Arial; max-width: 500px; margin: 50px auto; padding: 30px; border: 1px solid #ddd;">
    <h1>Register</h1>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <form method="POST" action="/register">
        @csrf
        <p><input type="text" name="name" placeholder="Name" style="width: 100%; padding: 10px;" required></p>
        <p><input type="email" name="email" placeholder="Email" style="width: 100%; padding: 10px;" required></p>
        <p><input type="password" name="password" placeholder="Password" style="width: 100%; padding: 10px;" required></p>
        <p><input type="password" name="password_confirmation" placeholder="Confirm Password" style="width: 100%; padding: 10px;" required></p>
        <p><button type="submit" style="width: 100%; padding: 12px; background: #007bff; color: white;">Register</button></p>
    </form>
    <p><a href="/login">Already registered? Login</a></p>
</body>
</html>
