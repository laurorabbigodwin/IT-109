<!Doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard</title></head>
<body>
  <div style="max-width:700px;margin:60px auto;font-family:Segoe UI,Arial,sans-serif;">
    <h1>Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name ?? auth()->user()->email }}!</p>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </div>
</body>
</html>
