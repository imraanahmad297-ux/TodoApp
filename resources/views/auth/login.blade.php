<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-image: url('{{ asset('storage/images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            top: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.45) 0%, transparent 70%);
            filter: blur(40px);
            pointer-events: none;
        }

        body::after {
            content: "";
            position: absolute;
            bottom: -15%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(219, 39, 119, 0.35) 0%, transparent 70%);
            filter: blur(5px);
            pointer-events: none;
        }

        .glass-card {
            width: 100%;
            max-width: 440px;
            padding: 2.75rem 2.25rem;
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(63, 61, 61, 0.25), rgba(60, 30, 110, 0.35));
            backdrop-filter: blur(5px) saturate(180%);
            -webkit-backdrop-filter: blur(5px) saturate(180%);
            border: 1px solid rgba(243, 237, 237, 0.195);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.45),
                        inset 0 1px 1px rgba(255, 255, 255, 0.15);
            position: relative;
            z-index: 1;
        }

        .glass-card h1 {
            color: #fff;
            font-weight: 700;
            font-size: 1.85rem;
            text-align: center;
            margin-bottom: 0.4rem;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.6);
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .glass-card label {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .glass-input {
            width: 100%;
            padding: 0.9rem 1.1rem;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: all 0.25s ease;
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.45);
        }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(167, 139, 250, 0.7);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
            color: #fff;
        }

        .form-check-input {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .form-check-input:checked {
            background-color: #7c3aed;
            border-color: #7c3aed;
        }

        .form-check-label {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.9rem;
        }

        .forgot-link {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            text-decoration: underline;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #fff;
        }

        .glass-btn {
            width: 100%;
            margin-top: 1.75rem;
            padding: 0.9rem;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.45);
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
        }

        .glass-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(124, 58, 237, 0.6);
            color: #fff;
            opacity: 0.95;
        }

        .glass-btn:active {
            transform: translateY(0);
        }

        .invalid-feedback {
            color: #fca5a5;
        }

        .status-alert {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.35);
            color: #86efac;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="glass-card">
        <h1>Welcome Back</h1>
        <p class="subtitle">Login to continue</p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="status-alert mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="glass-input @error('email') is-invalid @enderror"
                       required autofocus autocomplete="username" placeholder="you@example.com">
                @error('email')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password">{{ __('Password') }}</label>
                <input id="password" type="password" name="password"
                       class="glass-input @error('password') is-invalid @enderror"
                       required autocomplete="current-password" placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">
                    {{ __('Remember me') }}
                </label>
            </div>

            <div class="d-flex align-items-center justify-content-between mt-4">
                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @else
                    <span></span>
                @endif
            </div>

            <button type="submit" class="glass-btn">
                {{ __('Log in') }}
            </button>
        </form>
    </div>

</body>
</html>