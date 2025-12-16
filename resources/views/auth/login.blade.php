<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div style="max-width:420px;margin:3rem auto;padding:1.5rem;border:1px solid #eee;border-radius:8px;">

        <div style="text-align:center;margin-bottom:1rem;">
            <img src="/images/logo.png" alt="logo" style="max-width:120px;">
            <h2>Sign in</h2>
        </div>

        {{-- Error Message --}}
        @if($errors->any())
            <div style="color:#b91c1c;margin-bottom:1rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                style="width:100%;padding:.5rem;margin-bottom:.5rem">

            <label>Password</label>
            <input type="password" name="password" required
                style="width:100%;padding:.5rem;margin-bottom:.5rem">

            <div style="margin-bottom:.5rem;">
                <label><input type="checkbox" name="remember"> Remember me</label>
            </div>

            <button type="submit" style="width:100%;padding:.6rem;">Login</button>
        </form>

        <div style="text-align:center;margin:1rem 0;">
            <a href="{{ route('register') }}">Create an account</a>
        </div>

        <div style="text-align:center;margin-top:1rem;">
            <a href="{{ route('google.redirect') }}"
               style="display:inline-block;padding:.5rem 1rem;border:1px solid #ccc;border-radius:6px;text-decoration:none;">
                Sign in with Google
            </a>
        </div>

    </div>
</body>
</html>
