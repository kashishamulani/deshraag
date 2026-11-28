<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Deshraag Admin</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: #f1f3f6; font-family: Arial, sans-serif;
        }
        .login-box {
            width: 100%; max-width: 380px; padding: 32px;
            background: #fff; border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }
        h2 { margin: 0 0 24px; text-align: center; color: #2a3f54; }
        label { display: block; margin-bottom: 6px; font-size: 14px; color: #555; }
        input {
            width: 100%; padding: 10px 12px; margin-bottom: 16px;
            border: 1px solid #ccd0d5; border-radius: 4px; font-size: 15px;
        }
        input:focus { outline: none; border-color: #2a3f54; }
        button {
            width: 100%; padding: 11px; border: 0; border-radius: 4px;
            background: #2a3f54; color: #fff; font-size: 15px; cursor: pointer;
        }
        button:hover { background: #1f2f3f; }
        .error {
            margin-bottom: 16px; padding: 10px 12px; border-radius: 4px;
            background: #fdecea; color: #b42318; font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Deshraag Admin</h2>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <label for="admin_name">Username</label>
            <input type="text" id="admin_name" name="admin_name"
                   value="{{ old('admin_name') }}" required autofocus>

            <label for="admin_pass">Password</label>
            <input type="password" id="admin_pass" name="admin_pass" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>