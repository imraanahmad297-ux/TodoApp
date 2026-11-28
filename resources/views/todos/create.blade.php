<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Todo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

        /* subtle glowing blob like screenshot's blue swirl */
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

        .glass-card {
            width: 100%;
            max-width: 460px;
            padding: 2.75rem 2.25rem;
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(13, 10, 21, 0.25), rgba(60, 30, 110, 0.35));
            backdrop-filter: blur(5px) saturate(180%);
            -webkit-backdrop-filter: blur(5px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.18);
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

        .glass-btn-m {
    display: inline-flex;
    align-items: center;
    gap: 8px;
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
    </style>
</head>
<body>

    <div class="glass-card">
        <h1>Create Todo</h1>
        <p class="subtitle">Stay organized, stay clear.</p>

        <form action="{{ route('todos.store') }}" method="POST">
            @csrf
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="glass-input form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Enter Todo">
            @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
            <button type="submit" class="glass-btn">Save Todo</button>

           <a href="{{ route('todos.index') }}" class="glass-btn-m">
                🏠 Back to Home
            </a>
        </form>
    </div>

</body>
</html>