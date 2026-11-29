<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola - Bank Sampah RW 04</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(120deg, rgba(5, 39, 27, .96), rgba(12, 83, 55, .88)),
                url('/images/hero-bank-sampah.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            color: white;
        }

        .container {
            width: 100%;
            max-width: 1050px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
        }

        .welcome {
            padding: 65px 55px;
            background:
                linear-gradient(145deg, rgba(7,48,33,.88), rgba(15,105,66,.82)),
                url('/images/hero-bank-sampah.jpg') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 65px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: #a5d66c;
            color: #174d32;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 25px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .welcome h1 {
            font-size: 37px;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .welcome h1 span {
            color: #b5e77d;
        }

        .welcome p {
            color: #e0eee5;
            font-size: 14px;
            line-height: 1.9;
            max-width: 390px;
        }

        .welcome-bottom {
            margin-top: 65px;
            color: #d2e7d9;
            font-size: 12px;
        }

        .login-panel {
            padding: 65px 50px;
            color: #263d31;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-panel .small-title {
            color: #659b59;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .login-panel h2 {
            font-size: 29px;
            color: #164a31;
            margin-bottom: 10px;
        }

        .description {
            color: #829087;
            font-size: 13px;
            margin-bottom: 35px;
            line-height: 1.7;
        }

        .error-message {
            background: #fff0ef;
            border: 1px solid #ffd2ce;
            color: #b83b32;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #365443;
            margin-bottom: 9px;
        }

        .input-box {
            display: flex;
            align-items: center;
            border: 1px solid #dce7df;
            border-radius: 11px;
            padding: 0 15px;
            transition: .2s;
        }

        .input-box:focus-within {
            border-color: #4b9b60;
            box-shadow: 0 0 0 3px rgba(75,155,96,.12);
        }

        .input-box span {
            font-size: 17px;
            color: #78a47d;
        }

        input {
            width: 100%;
            border: none;
            outline: none;
            padding: 15px 12px;
            font-family: inherit;
            font-size: 13px;
            color: #263d31;
            background: transparent;
        }

        input::placeholder {
            color: #b3beb6;
        }

        .login-button {
            width: 100%;
            border: none;
            border-radius: 11px;
            padding: 15px;
            background: #176b43;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: .2s;
        }

        .login-button:hover {
            background: #105333;
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            color: #65936d;
            text-decoration: none;
            font-size: 12px;
            margin-top: 25px;
        }

        .back-link:hover {
            color: #176b43;
        }

        .footer {
            text-align: center;
            color: #a0aaa3;
            font-size: 10px;
            margin-top: 45px;
        }

        @media (max-width: 750px) {
            body {
                padding: 18px;
            }

            .container {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 35px 30px;
            }

            .brand {
                margin-bottom: 30px;
            }

            .welcome h1 {
                font-size: 28px;
            }

            .welcome-bottom {
                margin-top: 25px;
            }

            .login-panel {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <section class="welcome">
            <div class="brand">
                <div class="brand-icon">♻</div>
                <div class="brand-name">
                    BANK SAMPAH<br>
                    RW 04 CIKOKOL
                </div>
            </div>

            <h1>
                Bersama Kita<br>
                Wujudkan <span>Lingkungan</span><br>
                yang Lebih Bersih.
            </h1>

            <p>
                Selamat datang di sistem informasi Bank Sampah RW 04 Cikokol.
                Kelola data, kegiatan, pengumpulan, dan penimbangan sampah
                dengan lebih mudah dan terorganisir.
            </p>

            <div class="welcome-bottom">
                ♻ Mengelola Sampah, Menjaga Masa Depan.
            </div>
        </section>

        <section class="login-panel">
            <div class="small-title">Area Pengelola</div>
            <h2>Selamat Datang!</h2>
            <p class="description">
                Silakan masuk menggunakan akun pengelola
                untuk mengakses sistem Bank Sampah.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-box">
                        <span>♙</span>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <span>🔒</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Dashboard →
                </button>
            </form>

            <a href="{{ route('dashboard.publik') }}" class="back-link">
                ← Kembali ke Halaman Utama
            </a>

            <div class="footer">
                © {{ date('Y') }} Bank Sampah RW 04 Cikokol
            </div>
        </section>

    </div>
</body>
</html>
