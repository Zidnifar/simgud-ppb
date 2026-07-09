<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMGUD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; height: 100vh; align-items: center; justify-content: center; margin: 0; }
        .login-box { background: #fff; border: 1px solid #ddd; width: 340px; }
        .login-header { background: #2c2c2c; color: #fff; padding: 12px 16px; font-weight: bold; }
        .login-body { padding: 20px; }
        .form-row { margin-bottom: 14px; }
        .form-row label { display: block; margin-bottom: 4px; font-size: 14px; }
        .form-row input { width: 100%; padding: 7px 8px; border: 1px solid #ccc; border-radius: 3px; box-sizing: border-box; }
        .btn-primary { width: 100%; padding: 8px; background: #2c6fbb; color: #fff; border: none; border-radius: 3px; cursor: pointer; font-size: 14px; }
        .error { color: #c0392b; font-size: 13px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-header">Login SIMGUD</div>
        <div class="login-body">
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-row">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
