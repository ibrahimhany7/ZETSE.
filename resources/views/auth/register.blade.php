<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

<title>Create account · ZETSE</title>
<style>
:root{--card:#0f1730;--line:#1e2a4a;--text:#e8ecff;--muted:#8b96b8;--brand:#5b73f2}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;place-items:center;background:radial-gradient(1200px 600px at 20% -10%,#1b2a63 0%,#070b18 55%),#070b18;font-family:ui-sans-serif,system-ui,"Segoe UI",Arial,sans-serif;color:var(--text);padding:24px}
.card{width:100%;max-width:420px;background:linear-gradient(180deg,#101a34,#0c1428);border:1px solid var(--line);border-radius:18px;padding:30px 30px 34px;box-shadow:0 30px 80px rgba(0,0,0,.45)}
.top{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px}
.back{display:inline-flex;align-items:center;gap:6px;color:var(--muted);font-size:14px;text-decoration:none;border:1px solid var(--line);padding:7px 12px;border-radius:9px;background:#0a1122}
.back:hover{color:var(--text);border-color:#2b3a63}
.brand{display:flex;align-items:center;gap:10px}
.brand svg{width:28px;height:28px}
.brand .word{font-size:21px;font-weight:800;letter-spacing:.5px}
.brand .word i{color:var(--brand);font-style:normal}
h1{font-size:20px;margin:0 0 6px}
p.sub{margin:0 0 22px;color:var(--muted);font-size:14px}
label{display:block;font-size:13px;color:#b9c2de;margin:0 0 6px}
input{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#0a1122;color:var(--text);font-size:15px;outline:none}
input:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(91,115,242,.25)}
.field{margin-bottom:14px}
.err{color:#ff8b8b;font-size:13px;margin-top:6px}
button{width:100%;padding:13px;margin-top:8px;border:0;border-radius:10px;background:linear-gradient(180deg,#6b84ff,#4a63e8);color:#fff;font-size:15px;font-weight:600;cursor:pointer}
button:hover{filter:brightness(1.08)}
a.link{color:#9db0ff;font-size:14px;text-decoration:none}
a.link:hover{text-decoration:underline}
.foot{margin-top:20px;text-align:center;color:var(--muted);font-size:14px}
</style>
</head>
<body>
<div class="card">
  <div class="top">
    <a class="back" href="{{ route('login') }}">&#8592; Back</a>
    <div class="brand">
      <svg viewBox="0 0 48 48" aria-hidden="true">
        <rect x="4" y="6" width="16" height="36" rx="6" fill="#93a9f5"/>
        <rect x="26" y="6" width="18" height="15" rx="6" fill="#7b96f2"/>
        <rect x="26" y="27" width="18" height="15" rx="6" fill="#7b96f2"/>
      </svg>
      <div class="word">ZETSE<i>.</i></div>
    </div>
  </div>

  <h1>Create your account</h1>
  <p class="sub">Start organising your tasks in one place.</p>

  <form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="field">
      <label for="name">Name</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
      @error('name') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
      @error('email') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
      <label for="password">Password</label>
      <input id="password" type="password" name="password" required autocomplete="new-password">
      @error('password') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
      <label for="password_confirmation">Confirm password</label>
      <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
    </div>

    <button type="submit">Register</button>
  </form>

  <div class="foot">Already registered? <a class="link" href="{{ route('login') }}">Log in</a></div>
</div>
</body>
</html>