<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management System</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 60px 70px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 25px 40px rgba(0,0,0,0.15);
            width: 420px;
        }

        h1 {
            margin-bottom: 10px;
            font-size: 28px;
            color: #1e3a8a;
        }

        .subtitle {
            color: #555;
            font-size: 15px;
            margin-bottom: 35px;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        a, button {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        a {
            background: #2563eb;
            color: white;
        }

        a:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        button {
            background: #dc2626;
            color: white;
        }

        button:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Employee Management</h1>
        <p class="subtitle">
            Manage attendance, tasks, and performance efficiently
        </p>

        <div class="actions">
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endguest

            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth
        </div>

        <div class="footer">
            © {{ date('Y') }} Employee Management System
        </div>
    </div>
</body>
</html>
