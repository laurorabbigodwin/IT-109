<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div style="max-width:420px;margin:3rem auto;padding:1.5rem;border:1px solid #eee;border-radius:8px;">

        <div style="text-align:center;margin-bottom:1rem;">
            <img src="/images/logo.png" alt="logo" style="max-width:120px;">
            <h2>Create account</h2>
        </div>

        {{-- Error Messages --}}
        @if($errors->any())
            <div style="color:#b91c1c;margin-bottom:1rem;">
                <ul style="padding-left:1rem;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.attempt') }}">
            @csrf

            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" required
                style="width:100%;padding:.5rem;margin-bottom:.5rem">

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                style="width:100%;padding:.5rem;margin-bottom:.5rem">

            <label>Password</label>
            <input type="password" name="password" required
                style="width:100%;padding:.5rem;margin-bottom:.5rem">

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required
                style="width:100%;padding:.5rem;margin-bottom:.5rem">

            <button type="submit" style="width:100%;padding:.6rem;">Register</button>
        </form>

        <div style="text-align:center;margin-top:1rem;">
            <a href="{{ route('google.redirect') }}"
               style="display:inline-block;padding:.5rem 1rem;border:1px solid #ccc;border-radius:6px;text-decoration:none;">
                Continue with Google
            </a>
        </div>

        <div style="text-align:center;margin-top:1rem;">
            <a href="{{ route('login') }}">Already have an account? Sign in</a>
        </div>

    </div>
</body>
</html>
