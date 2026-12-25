<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SatellitesDatabase: Login</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    <div class="admin-rectangle">
        <form method="POST" action="{{ route('admin.authenticate') }}">
            @csrf

            <input type="text" name="login" placeholder="Login" required>

            <input type="password" name="password" placeholder="Password" required>

            @error('login')
                <p>{{ $message }}</p>
            @enderror

            <button type="submit">Sign in</button>
        </form>
    </div>
</body>