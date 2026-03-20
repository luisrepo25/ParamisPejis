<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
    <style>
        body { font-family: "Instrument Sans", sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        .top { display: flex; justify-content: space-between; align-items: center; padding: 18px 24px; background: linear-gradient(90deg, #12355b, #1d5f9f); color: #fff; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; padding: 20px; }
        .card { background: #fff; border-radius: 14px; padding: 18px; box-shadow: 0 10px 20px rgba(15, 23, 42, .08); }
        .card a { color: #0f766e; font-weight: 700; text-decoration: none; }
        .logout { border: none; border-radius: 10px; padding: 10px 12px; cursor: pointer; background: #f97316; color: white; }
        .flash { margin: 16px 20px 0; background: #dcfce7; color: #166534; border: 1px solid #86efac; border-radius: 10px; padding: 10px 12px; }
    </style>
</head>
<body>
<header class="top">
    <div>
        <strong>Administrador</strong>
        <div>Bienvenido, {{ auth()->user()->name }}</div>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="logout" type="submit">Cerrar sesion</button>
    </form>
</header>
@if (session('success'))
    <p class="flash">{{ session('success') }}</p>
@endif
<main class="grid">
    <article class="card">
        <h3>Gestion de clientes</h3>
        <p>Administra altas, cambios y eliminaciones de clientes del sistema.</p>
        <a href="{{ route('admin.clientes.index') }}">Ir al CRUD de clientes</a>
    </article>
    <article class="card"><h3>Inventario global</h3><p>Supervision completa de productos y stock.</p></article>
    <article class="card"><h3>Reportes de ventas</h3><p>Indicadores historicos y resumen financiero.</p></article>
</main>
</body>
</html>
