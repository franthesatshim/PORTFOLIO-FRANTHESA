<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio - Franthesa')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        .admin-nav {
            background: var(--text-dark);
            padding: 15px;
            text-align: center;
        }
        .admin-nav a {
            color: var(--white);
            margin: 0 15px;
            text-decoration: none;
            font-weight: 600;
        }
        .admin-nav a:hover {
            color: var(--primary-pink);
        }
        .container-admin {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }
        .btn-primary { background: var(--primary-pink); color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn:hover { opacity: 0.8; transform: translateY(-2px); }
        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .action-buttons form {
            margin: 0;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-top: 20px;
        }
        th {
            padding: 15px;
            text-align: left;
            background: #f8f9fa;
            color: var(--text-dark);
            font-weight: 700;
            border-bottom: 2px solid var(--soft-pink);
        }
        td {
            padding: 15px;
            background: white;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        tr:hover td {
            background: #fff9fa;
        }
        .td-image img {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <nav class="admin-nav">
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('projects.index') }}">Gérer Projets</a>
        <a href="{{ route('messages.index') }}">Messages</a>
    </nav>

    <div class="container-admin">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer>
        <p>© 2026 - Portfolio Franthesa</p>
    </footer>
</body>
</html>
