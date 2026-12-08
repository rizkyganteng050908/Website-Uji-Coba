<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Kasir Alat Tulis</title>
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #f8f9fa; font-family: sans-serif; }
        .login-box { width: 380px; background: #fff; border: 1px solid #ccc; border-radius: 12px; padding: 36px 28px; text-align: center; }
        .form-group { text-align: left; margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        input { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #fff; border: 1.5px solid #222; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        button:hover { background: #222; color: #fff; }
    </style>
</head>
<body>
    <div class="login-box">
        <div style="font-size: 40px; margin-bottom: 10px;">🖊️</div>
        <h2 style="margin: 0;">SISTEM KASIR<br>ALAT TULIS</h2>
        <hr style="margin: 18px 0; border: 0; border-top: 1px solid #ddd;">
        <p style="font-size: 14px; color: #555; margin-bottom: 20px;">Silakan login untuk melanjutkan</p>

        @if(session('error'))
            <div style="color: red; font-size: 13px; margin-bottom: 12px;">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="Username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="Password" placeholder="Masukkan password" required>
            </div>
            <button type="submit">LOGIN</button>
        </form>
    </div>
</body>
</html>