
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Individu B</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Buat akun untuk mulai menggunakan aplikasi</p>
            </div>

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                        placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit">Register</button>

                <p class="auth-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
