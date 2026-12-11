<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Console Login — {{ newsroomSetting('masthead_en', 'Gyalchi Sarshog') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Tibetan:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', system-ui, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background:
                linear-gradient(135deg, rgba(38, 9, 9, 0.84), rgba(20, 10, 8, 0.72)),
                url('{{ asset('public/uploads/images/bhutan/hero-dzong.webp') }}') center/cover no-repeat;
            color: #FFFDF6;
        }
        .login-glass {
            width: 100%;
            max-width: 440px;
            border-radius: 18px;
            background: rgba(34, 14, 13, 0.72);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(242, 217, 139, 0.35);
            box-shadow: 0 32px 64px -16px rgba(0, 0, 0, 0.65);
            overflow: hidden;
        }
        .brocade {
            height: 6px;
            background: repeating-linear-gradient(90deg, #7A1C1C 0 24px, #C99A2B 24px 36px, #4D0F0F 36px 48px, #E4D8BE 48px 54px);
        }
        .login-body { padding: 2rem; }
        .dz { font-family: 'Noto Serif Tibetan', serif; font-size: 1.65rem; color: #F2D98B; font-weight: 700; text-align: center; }
        .title { font-family: 'Fraunces', serif; font-size: 1.45rem; letter-spacing: 0.12em; font-weight: 900; text-align: center; margin: 0.2rem 0 0; }
        .sub { text-align: center; font-size: 0.82rem; color: rgba(255, 255, 255, 0.72); margin: 0.35rem 0 1.5rem; }
        label { display: block; font-size: 0.78rem; font-weight: 700; color: #F2D98B; margin-bottom: 0.35rem; }
        input[type="email"], input[type="password"] {
            width: 100%;
            min-height: 46px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            padding: 0.6rem 0.9rem;
            font-size: max(1rem, 0.92rem);
            margin-bottom: 1rem;
        }
        input:focus { outline: 2px solid #C99A2B; border-color: #C99A2B; }
        .btn-submit {
            width: 100%;
            min-height: 46px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #C99A2B, #E6BA4E);
            color: #1F120E;
            font-weight: 800;
            font-size: 0.95rem;
            cursor: pointer;
            margin-top: 0.4rem;
        }
        .btn-submit:hover { filter: brightness(1.07); }
        .alert-err {
            background: rgba(220, 38, 38, 0.22);
            border: 1px solid rgba(248, 113, 113, 0.55);
            color: #FECACA;
            padding: 0.7rem 0.9rem;
            border-radius: 10px;
            font-size: 0.82rem;
            margin-bottom: 1rem;
        }
        .back-link { display: block; text-align: center; margin-top: 1.25rem; font-size: 0.8rem; color: rgba(255, 255, 255, 0.72); text-decoration: none; }
        .back-link:hover { color: #F2D98B; text-decoration: underline; }
    </style>
</head>
<body>
    <main class="login-glass">
        <div class="brocade" aria-hidden="true"></div>
        <div class="login-body">
            <div class="dz">{{ newsroomSetting('masthead_dz', 'རྒྱལ་སྤྱི་གསར་ཤོག།') }}</div>
            <h1 class="title">{{ strtoupper(newsroomSetting('masthead_en', 'Gyalchi Sarshog')) }}</h1>
            <p class="sub">Editorial &amp; Super Admin Command Console</p>

            @if(session('error'))
                <div class="alert-err" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-err" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="staff-email">Staff Email</label>
                    <input id="staff-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="superadmin@gmail.com">
                </div>
                <div>
                    <label for="staff-password">Password</label>
                    <input id="staff-password" type="password" name="password" required autocomplete="current-password" placeholder="Enter password">
                </div>
                <button type="submit" class="btn-submit">Sign In to Console</button>
            </form>

            <a href="{{ route('home') }}" class="back-link">← Return to Gyalchi Sarshog Homepage</a>
        </div>
    </main>
</body>
</html>
