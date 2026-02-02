<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    @livewireStyles
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, #dc2626 0%, #1f2937 100%);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            display: inline-block;
        }

        .nav-buttons a, .nav-buttons button {
            margin-left: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .nav-buttons a:first-child {
            color: #1e40af;
            border: 1px solid #1e40af;
            background: transparent;
        }

        .nav-buttons a:last-child {
            background: #dc2626;
            color: #fff;
        }

        main {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }

        footer {
            background: #f9fafb;
            border-top: 1px solid #eee;
            padding: 2rem 0;
            margin-top: 4rem;
        }

        footer .content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            text-align: center;
        }

        footer a {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }

        footer a:hover {
            color: #1e40af;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        button {
            font-size: inherit;
        }
    </style>
    @yield('styles')
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="{{ route('home') }}" class="logo">Documentos Normativos</a>
                <nav class="nav-buttons">
                    @auth
                        <a href="{{ route('dashboard') }}">Panel</a>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: #dc2626; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; border: none; cursor: pointer;">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Iniciar sesión</a>
                        <a href="{{ route('register') }}">Registrarse</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning">{{ session('warning') }}</div>
            @endif

            @if (session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="content">
                <div>
                    <h4>Legal</h4>
                    <a href="#">Términos de servicio</a><br>
                    <a href="#">Política de privacidad</a>
                </div>
                <div>
                    <h4>Soporte</h4>
                    <a href="mailto:info@docs.local">Contacto</a><br>
                    <a href="#">Preguntas frecuentes</a>
                </div>
                <div>
                    <h4>&copy; 2026 Documentos Normativos</h4>
                    <p>Plataforma segura de distribución de estándares</p>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
    @yield('scripts')
</body>
</html>
