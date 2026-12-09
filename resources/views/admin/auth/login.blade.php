<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | TokoKita</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f6fc;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 540px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(30, 60, 110, 0.10);
        }

        .login-banner {
            background: linear-gradient(145deg, #2458e8, #4778f5);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 29px;
            font-weight: bold;
            margin-bottom: 65px;
        }

        .brand span {
            color: #dbe7ff;
        }

        .login-banner h1 {
            font-size: 34px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .login-banner p {
            line-height: 1.8;
            color: #e2eaff;
            font-size: 14px;
        }

        .login-form {
            padding: 65px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            font-size: 27px;
            color: #18243d;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #7a879b;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #26334c;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce3ef;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #3161ed;
            box-shadow: 0 0 0 3px rgba(49, 97, 237, 0.10);
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: #285bea;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #194bd4;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .alert-error {
            background: #fff0f0;
            color: #c53030;
        }

        .alert-success {
            background: #e9f9ef;
            color: #21834b;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #4771dc;
            text-decoration: none;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-banner {
                padding: 35px;
            }

            .brand {
                margin-bottom: 25px;
            }

            .login-banner h1 {
                font-size: 27px;
            }

            .login-form {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        {{-- Banner --}}
        <div class="login-banner">

            <div class="brand">
                Toko<span>Kita</span>
            </div>

            <h1>Selamat Datang Kembali!</h1>

            <p>
                Masuk ke panel administrator TokoKita
                untuk mengelola produk, pelanggan,
                pesanan, dan laporan penjualan.
            </p>

        </div>

        {{-- Form Login --}}
        <div class="login-form">

            <h2>Login Admin</h2>

            <p class="subtitle">
                Silakan masukkan akun administrator Anda.
            </p>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Admin</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email admin"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Dashboard
                </button>

            </form>

            <a href="{{ url('/katalog') }}" class="back-link">
                ← Kembali ke halaman toko
            </a>

        </div>

    </div>

</body>
</html>
