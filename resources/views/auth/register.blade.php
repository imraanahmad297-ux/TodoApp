<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Instrument Sans', 'Segoe UI', Roboto, sans-serif;
            background-image: url('{{ asset('storage/images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
            padding: 2rem 1rem;
        }

        body::before {
            content: "";
            position: fixed;
            top: -15%;
            right: -10%;
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.35) 0%, transparent 70%);
            filter: blur(70px);
            pointer-events: none;
        }

        body::after {
            content: "";
            position: fixed;
            bottom: -20%;
            left: -12%;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(219, 39, 119, 0.25) 0%, transparent 70%);
            filter: blur(70px);
            pointer-events: none;
        }

        .glass-card {
            width: 100%;
            max-width: 460px;
            padding: 2.75rem 2.25rem;
            border-radius: 26px;
            position: relative;
            z-index: 1;

            background: linear-gradient(155deg, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0.05) 45%, rgba(255,255,255,0.1) 100%);
            backdrop-filter: blur(22px) saturate(160%);
            -webkit-backdrop-filter: blur(22px) saturate(160%);
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.35),
                inset 0 1px 1px rgba(255,255,255,0.25),
                inset 0 -1px 1px rgba(0, 0, 0, 0.15);
        }

        .glass-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 45%;
            border-radius: 26px 26px 60% 60% / 26px 26px 40% 40%;
            background: linear-gradient(180deg, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }

        .glass-card > * { position: relative; z-index: 1; }

        .glass-card h1 {
            color: #fff;
            font-weight: 700;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 0.35rem;
            letter-spacing: -0.02em;
        }

        .subtitle {
            color: rgba(255,255,255,0.6);
            text-align: center;
            font-size: 0.88rem;
            margin-bottom: 2rem;
        }

        .glass-card label {
            color: rgba(255,255,255,0.85);
            font-weight: 500;
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
            display: block;
        }

        .glass-input {
            width: 100%;
            padding: 0.8rem 1.05rem;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(6px);
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
        }

        .glass-input::placeholder { color: rgba(255,255,255,0.4); }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(167, 139, 250, 0.7);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
            color: #fff;
        }

        .invalid-feedback { color: #fca5a5; font-size: 0.82rem; }

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.75rem;
            flex-wrap: wrap;
        }

        .login-link {
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.85rem;
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color 0.2s ease;
        }
        .login-link:hover { color: #fff; }

        .glass-btn {
            padding: 0.8rem 1.75rem;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            color: #fff;
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.4);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }
        .glass-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(124, 58, 237, 0.5);
            color: #fff;
        }
        .glass-btn:active { transform: translateY(0); }
    </style>
</head>
<body>

    <div class="glass-card">
        <h1>Create Account</h1>
        <p class="subtitle">Join us and get organized today.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name">{{ __('Name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="glass-input @error('name') is-invalid @enderror"
                       required autofocus autocomplete="name" placeholder="Your full name">
                @error('name')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="glass-input @error('email') is-invalid @enderror"
                       required autocomplete="username" placeholder="you@example.com">
                @error('email')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password">{{ __('Password') }}</label>
                <input id="password" type="password" name="password"
                       class="glass-input @error('password') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="glass-input @error('password_confirmation') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="••••••••">
                @error('password_confirmation')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">
                <a class="login-link" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <button type="submit" class="glass-btn">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

</body>
</html>