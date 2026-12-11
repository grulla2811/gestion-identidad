<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-arena: #f4f1ea;
            --superficie: #ffffff;
            --borde: #e4ded2;
            --bosque: #143d32;
            --bosque-medio: #1e5647;
            --acento: #c26d2d;
            --texto: #1c2421;
            --texto-suave: #5c6863;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #ebe5d8 0%, var(--bg-arena) 55%);
            color: var(--texto);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .tarjeta-login {
            width: 100%;
            max-width: 420px;
            background: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: 18px;
            padding: 34px 30px;
            box-shadow: 0 14px 36px rgba(20, 61, 50, 0.08);
            text-align: center;
        }
        h1 {
            font-family: 'Space Grotesk', sans-serif;
            margin: 0 0 24px;
            font-size: 1.7rem;
            color: var(--bosque);
            letter-spacing: -0.02em;
        }
        .campo {
            text-align: left;
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 0.92rem;
            color: var(--texto);
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d5cec0;
            background: #fcfbf8;
            border-radius: 9px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--texto);
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--bosque);
            box-shadow: 0 0 0 3px rgba(20, 61, 50, 0.12);
        }
        .recordar {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: var(--texto-suave);
            text-align: left;
        }
        .recordar input[type="checkbox"] {
            width: auto;
            accent-color: var(--bosque);
            cursor: pointer;
        }
        .btn-ingresar {
            width: 100%;
            background: var(--bosque);
            color: #ffffff;
            border: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-size: 0.98rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(20, 61, 50, 0.22);
            transition: background 0.15s, transform 0.15s;
        }
        .btn-ingresar:hover {
            background: var(--bosque-medio);
            transform: translateY(-1px);
        }
        .alerta-error {
            background: #fef2f2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.88rem;
            text-align: left;
        }
        .volver {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            color: var(--acento);
            text-decoration: none;
            padding: 8px;
            border-radius: 10px;
            transition: background 0.15s, transform 0.15s;
        }
        .volver:hover {
            background: #fef6ee;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<div class="tarjeta-login">
    <h1>Panel Administrativo</h1>

    @if ($errors->any())
        <div class="alerta-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <label class="recordar">
            <input type="checkbox" name="remember" @checked(old('remember'))>
            <span>Mantener sesión iniciada</span>
        </label>

        <button type="submit" class="btn-ingresar">Ingresar</button>
    </form>

    <a href="{{ route('inicio') }}" class="volver" title="Volver al inicio" aria-label="Volver al inicio">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 10.5L12 3l9 7.5" />
            <path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5" />
        </svg>
    </a>
</div>
</body>
</html>