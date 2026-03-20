<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Ferreteria ALA</title>
    <style>
        body {
            font-family: "Instrument Sans", sans-serif;
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 15%, rgba(255, 174, 66, 0.35), transparent 30%),
                radial-gradient(circle at 85% 80%, rgba(255, 98, 0, 0.25), transparent 35%),
                linear-gradient(135deg, #1d2733 0%, #102a43 55%, #3b4252 100%);
            color: #ecf0f3;
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: rgba(9, 25, 41, 0.84);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 20px;
            backdrop-filter: blur(8px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            padding: 30px;
            animation: showUp .45s ease;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(255, 176, 32, 0.22);
            color: #ffd28b;
            font-size: 12px;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        h1 {
            margin: 16px 0 8px;
            font-size: 1.8rem;
        }

        p {
            margin: 0 0 20px;
            color: #c9d6e2;
        }

        .field {
            display: grid;
            gap: 8px;
            margin-bottom: 14px;
        }

        label {
            font-size: 0.95rem;
            color: #dbe7f3;
        }

        input {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.07);
            color: #f6fbff;
            border-radius: 12px;
            padding: 11px 12px;
        }

        input:focus {
            outline: 2px solid rgba(255, 181, 75, 0.9);
            border-color: transparent;
        }

        .options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 8px 0 20px;
            font-size: 0.9rem;
        }

        .button {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-weight: 700;
            font-size: 0.98rem;
            background: linear-gradient(135deg, #ffbe4f, #ff812f);
            color: #1a1207;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(255, 133, 23, 0.4);
        }

        .error {
            margin: 0 0 12px;
            font-size: .9rem;
            color: #ffb8b8;
        }

        .links {
            margin-top: 18px;
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: .9rem;
        }

        .links a {
            color: #ffcf8c;
            text-decoration: none;
        }

        @keyframes showUp {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>
<body>
<section class="auth-card">
    <span class="badge">Ferreteria ALA</span>
    <h1>Ingreso por rol</h1>
    <p>Accede con tu cuenta. El sistema detecta tu rol automaticamente.</p>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="error">{{ $error }}</div>
        @endforeach
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="field">
            <label for="email">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">Contrasena</label>
            <input id="password" type="password" name="password" required>
        </div>

        <div class="options">
            <label>
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Recordarme
            </label>
        </div>

        <button class="button" type="submit">Iniciar sesion</button>
    </form>

    <div class="links">
        <a href="{{ url('/') }}">Volver al inicio</a>
    </div>
</section>
</body>
</html>
