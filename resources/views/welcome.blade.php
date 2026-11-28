<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        html, body {
            height: 100%;
            font-family: -apple-system, BlinkMacSystemFont, 'Instrument Sans', 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: radial-gradient(circle at 80% 15%, #3b1e7a 0%, transparent 45%),
                        radial-gradient(circle at 10% 90%, #6a1b9a 0%, transparent 42%),
                        linear-gradient(135deg, #150c33 0%, #2a1259 45%, #1b1550 100%);
            color: #fff;
            position: relative;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ambient glow blobs */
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
            z-index: 0;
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
            z-index: 0;
        }

        /* ===== Reusable glass surface ===== */
        .glass {
            position: relative;
            background: linear-gradient(155deg, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0.05) 45%, rgba(255,255,255,0.1) 100%);
            backdrop-filter: blur(22px) saturate(160%);
            -webkit-backdrop-filter: blur(22px) saturate(160%);
            border: 1px solid rgba(255,255,255,0.18);
            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.35),
                inset 0 1px 1px rgba(255,255,255,0.25),
                inset 0 -1px 1px rgba(0, 0, 0, 0.15);
        }

        .glass::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 55%;
            border-radius: inherit;
            background: linear-gradient(180deg, rgba(255,255,255,0.16) 0%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }

        .glass > * { position: relative; z-index: 1; }

        /* ===== Header ===== */
        header.site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            padding: 0.9rem 1.5rem;
        }

        .header-inner {
            max-width: 1100px;
            margin: 0 auto;
            border-radius: 18px;
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 700;
            font-size: 1.15rem;
            color: #fff;
            text-decoration: none;
        }

        .brand svg { height: 22px; width: auto; color: #a78bfa; }

        nav.main-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.55rem 1.1rem;
            border-radius: 10px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.15);
            color: #fff;
        }

        .nav-link.cta {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: #fff;
            box-shadow: 0 6px 16px rgba(124, 58, 237, 0.4);
        }

        .nav-link.cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.55);
            color: #fff;
        }

        /* ===== Main / Hero ===== */
        main {
            flex: 1;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            padding: 4rem 1.5rem 3rem;
            position: relative;
            z-index: 1;
        }

        .hero {
            text-align: center;
            padding: 2.5rem 1rem 3.5rem;
        }

        .hero .eyebrow {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #c4b5fd;
            background: rgba(167, 139, 250, 0.12);
            border: 1px solid rgba(167, 139, 250, 0.3);
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 1.25rem;
        }

        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.4rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.1;
            color: #fff;
            margin-bottom: 1rem;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #a78bfa, #818cf8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p.lead {
            color: rgba(255,255,255,0.65);
            font-size: 1.05rem;
            max-width: 540px;
            margin: 0 auto 2rem;
        }

        .hero-actions {
            display: flex;
            gap: 0.9rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-glass-primary {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: #fff;
            border: none;
            padding: 0.8rem 1.75rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(124, 58, 237, 0.4);
            transition: all 0.2s ease;
        }
        .btn-glass-primary:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 14px 28px rgba(124, 58, 237, 0.5); }

        .btn-glass-secondary {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 0.8rem 1.75rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-glass-secondary:hover { background: rgba(255,255,255,0.16); color: #fff; }

        /* ===== Feature cards ===== */
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            margin-top: 1rem;
        }

        @media (max-width: 850px) {
            .features { grid-template-columns: 1fr; }
        }

        .feature-card {
            border-radius: 20px;
            padding: 1.75rem 1.5rem;
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(167, 139, 250, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c4b5fd;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #fff;
        }

        .feature-card p {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 0;
            line-height: 1.55;
        }

        /* ===== Footer ===== */
        footer.site-footer {
            padding: 1.5rem;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
            border-radius: 18px;
            padding: 1.5rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-inner .copy {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.55);
        }

        .footer-links {
            display: flex;
            gap: 1.5rem;
        }

        .footer-links a {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover { color: #c4b5fd; }
    </style>
</head>
<body>

    <!-- ===== Header ===== -->
    <header class="site-header">
        <div class="header-inner glass">
            <a href="{{ url('/') }}" class="brand">
                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="2" width="28" height="28" rx="8" fill="currentColor" fill-opacity="0.12"/>
                    <rect x="2" y="2" width="28" height="28" rx="8" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M10 16.5L14 20.5L22 11.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Todo App</span>
            </a>

            <nav class="main-nav">
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link cta">Create Account</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- ===== Main ===== -->
    <main>
        <section class="hero">
            <span class="eyebrow">Built with Laravel</span>
            <h1>Welcome to <span>Todo App</span></h1>
            <p class="lead">"Stay organized, stay clear — because a tidy task list means a clear, focused mind."</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-glass-primary">Go to Dashboard</a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-glass-primary">Create Account</a>
                    @endif
                    <a href="{{ route('login') }}" class="btn-glass-secondary">Log in</a>
                @endauth
            </div>
        </section>
    </main>

    <!-- ===== Footer ===== -->
    <footer class="site-footer">
        <div class="footer-inner glass">
            <span class="copy">&copy; {{ date('Y') }} Todo App. All rights reserved.</span>
            <div class="footer-links">
                <a href="https://laravel.com/docs" target="_blank">Docs</a>
                <a href="https://hostinger.com" target="_blank">Domain</a>
                <a href="https://github.com" target="_blank">GitHub</a>
            </div>
        </div>
    </footer>

</body>
</html>