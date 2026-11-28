@if(session('success'))
    <div class="alert alert-success text-center" role="alert">
        {{ session('success') }}
    </div>
@endif

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>

        html, body {
            overflow: hidden;
            height: 100%;
        }
        
        body {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, sans-serif;
            background-image: url('{{ asset('storage/images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(60px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .todo-item {
            opacity: 0;
            animation: fadeInUp 0.5s ease forwards;
        }

        .todo-item:nth-child(1) { animation-delay: 0.4s; }
        .todo-item:nth-child(2) { animation-delay: 0.48s; }
        .todo-item:nth-child(3) { animation-delay: 0.56s; }
        .todo-item:nth-child(4) { animation-delay: 0.64s; }
        .todo-item:nth-child(5) { animation-delay: 0.72s; }
        .todo-item:nth-child(6) { animation-delay: 0.8s; }
        .todo-item:nth-child(7) { animation-delay: 0.88s; }
        .todo-item:nth-child(8) { animation-delay: 0.96s; }

        .col-md-6:first-child .glass-panel {
            animation: slideInLeft 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .col-md-6:last-child .glass-panel {
            animation: slideInRight 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            animation-delay: 0.15s;
        }

        /* Start both hidden before animation kicks in, avoids flash */
        .glass-panel {
            opacity: 0;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 24px;
            border: 1px solid rgba(207, 207, 207, 0.4);

            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.6), inset 0 -1px 1px rgba(255, 255, 255, 0.1), 0 8px 32px rgba(0, 0, 0, 0.25), 0 1px 1px rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px) saturate(180%);
            -webkit-backdrop-filter: blur(18px);
            padding: 15px;
            color: #fff;
            height: 100%;
        }

        .glass-title {
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        .glass-subtitle {
            font-weight: 600;
            opacity: 0.9;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 10px;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            border: 1px solid rgba(207, 207, 207, 0.4);

            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.6), inset 0 -1px 1px rgba(255, 255, 255, 0.1), 0 8px 32px rgba(0, 0, 0, 0.25), 0 1px 1px rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px) saturate(180%);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 14px;
            padding: 10px 22px;
            font-weight: 500;
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.4);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .todo-item {
            background: rgb(218 79 79 / 16%);
            border: 1px solid rgb(44 21 170 / 31%);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 12px;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: all 0.2s ease;
        }

        .todo-list-wrap {
            max-height: 380px;
            overflow-y: auto;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.5) transparent;
        }

        .todo-list-wrap::-webkit-scrollbar {
            width: 6px;
        }
        .todo-list-wrap::-webkit-scrollbar-track {
            background: transparent;
        }
        .todo-list-wrap::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.4);
            border-radius: 10px;
        }
        .todo-list-wrap::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.6);
        }

        .todo-item:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: translateX(4px);
        }

        .empty-state {
            opacity: 0.75;
            font-style: italic;
            text-align: center;
            padding: 20px 0;
        }

        .side-image {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
        }

        .image-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .todo-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .todo-item span {
            flex: 1;
            word-break: break-word;
        }

        .btn-edit {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(207, 207, 207, 0.4);

            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.6), inset 0 -1px 1px rgba(255, 255, 255, 0.1), 0 8px 32px rgba(0, 0, 0, 0.25), 0 1px 1px rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px) saturate(180%);
            color: #fff;
            text-decoration: none;
            
            -webkit-backdrop-filter: blur(10px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4);
            transition: all 0.2s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .btn-edit:hover {
            background: rgba(255, 255, 255, 0.3);
            color: #fff;
            transform: scale(1.1) rotate(-8deg);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6), 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .btn-edit:active {
            transform: scale(0.95);
        }

        .delete-form {
            margin: 0;
            display: flex;
        }

        .btn-delete {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4);
            transition: all 0.2s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: pointer;
        }

        .btn-delete:hover {
            background: rgba(232, 64, 42, 0.35);
            border-color: rgba(232, 64, 42, 0.6);
            color: #fff;
            transform: scale(1.1) rotate(8deg);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 4px 10px rgba(0, 0, 0, 0.25);
        }

        .btn-delete:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row g-4 align-items-stretch">

            <!-- Left column: image -->
            <div class="col-md-6">
                <div class="glass-panel image-wrap">
                    <img src="https://plus.unsplash.com/premium_photo-1681487870238-4a2dfddc6bcb?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Todo illustration" class="side-image">
                </div>
            </div>

            <!-- Right column: todo app -->
            <div class="col-md-6">
                <div class="glass-panel">
                    <h1 class="glass-title text-center mb-2 h3">Welcome to Todo App</h1>
                    <p class="text-center mb-4" style="opacity:0.85;">Stay organized, stay clear.</p>

                    <div class="text-center mb-4">
                        <a href="{{ route('todos.create') }}" class="btn-glass">
                            <i class="bi bi-plus-circle"></i> Create New Todo
                        </a>
                    </div>

                    <h2 class="glass-subtitle h5 mb-3">Todo List</h2>

                       <div class="todo-list-wrap">
                            @forelse ($todos as $todo)
                                <div class="todo-item d-flex justify-content-between align-items-center">
                                    <span>{{ $todo->title }}</span>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('todos.edit', $todo->id) }}" class="btn-edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Delete this todo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="empty-state">No todos yet — add your first one!</p>
                            @endforelse
                        </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>