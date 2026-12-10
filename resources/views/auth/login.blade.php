<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<title>Log in · ZETSE</title>
<style>
:root{--card:#0f1730;--line:#1e2a4a;--text:#e8ecff;--muted:#8b96b8;--brand:#5b73f2}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:radial-gradient(1200px 600px at 20% -10%,#1b2a63 0%,#070b18 55%),#070b18;font-family:ui-sans-serif,system-ui,"Segoe UI",Arial,sans-serif;color:var(--text);padding:24px}
.card{width:100%;max-width:420px;background:linear-gradient(180deg,#101a34,#0c1428);border:1px solid var(--line);border-radius:18px;padding:34px 30px;box-shadow:0 30px 80px rgba(0,0,0,.45)}
.brand{display:flex;align-items:center;gap:12px;margin-bottom:26px}
.brand svg{width:34px;height:34px}
.brand .word{font-size:26px;font-weight:800;letter-spacing:.5px}
.brand .word i{color:var(--brand);font-style:normal}
h1{font-size:20px;margin:0 0 6px}
p.sub{margin:0 0 24px;color:var(--muted);font-size:14px}
label{display:block;font-size:13px;color:#b9c2de;margin:0 0 6px}
input[type=email],input[type=password]{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#0a1122;color:var(--text);font-size:15px;outline:none}
input:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(91,115,242,.25)}
.field{margin-bottom:16px}
.err{color:#ff8b8b;font-size:13px;margin-top:6px}
.row{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:18px 0 22px}
.remember{display:flex;align-items:center;gap:8px;color:var(--muted);font-size:14px}
a.link{color:#9db0ff;font-size:14px;text-decoration:none}
a.link:hover{text-decoration:underline}
button{width:100%;padding:13px;border:0;border-radius:10px;background:linear-gradient(180deg,#6b84ff,#4a63e8);color:#fff;font-size:15px;font-weight:600;cursor:pointer}
button:hover{filter:brightness(1.08)}
.status{background:rgba(80,220,160,.12);border:1px solid rgba(80,220,160,.35);color:#9ff0c8;padding:10px 12px;border-radius:10px;font-size:13px;margin-bottom:16px}
.foot{margin-top:22px;text-align:center;color:var(--muted);font-size:14px}
</style>
</head>
<body>
<div class="card">
  <div class="brand">
    <svg viewBox="0 0 48 48" aria-hidden="true">
      <rect x="4" y="6" width="16" height="36" rx="6" fill="#93a9f5"/>
      <rect x="26" y="6" width="18" height="15" rx="6" fill="#7b96f2"/>
      <rect x="26" y="27" width="18" height="15" rx="6" fill="#7b96f2"/>
    </svg>
    <div class="word">ZETSE<i>.</i></div>
  </div>

  @if (session('status'))
    <div class="status">{{ session('status') }}</div>
  @endif

  <h1>Welcome back</h1>
  <p class="sub">Log in to get back to your tasks.</p>

  <form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="field">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
      @error('email') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
      <label for="password">Password</label>
      <input id="password" type="password" name="password" required autocomplete="current-password">
      @error('password') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="row">
      <label class="remember" for="remember_me">
        <input id="remember_me" type="checkbox" name="remember">
        <span>Remember me</span>
      </label>
      @if (Route::has('password.request'))
        <a class="link" href="{{ route('password.request') }}">Forgot password?</a>
      @endif
    </div>

    <button type="submit">Log in</button>
  </form>

    <div class="foot">Don't have an account? <a class="link" href="{{ route('register') }}">Register</a></div>
</div>
</body>
</html>