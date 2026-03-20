<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Cliente</title>
    <style>
        body { font-family: "Instrument Sans", sans-serif; margin: 0; background: #f6fffb; color: #072a1f; }
        .top { display: flex; justify-content: space-between; align-items: center; padding: 18px 24px; background: linear-gradient(90deg, #047857, #059669); color: #ecfdf5; }
        .cards { padding: 20px; display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .card { background: white; border: 1px solid #a7f3d0; border-radius: 14px; padding: 16px; }
        .logout { border: none; border-radius: 10px; padding: 10px 12px; cursor: pointer; background: #0f766e; color: #fff; }
        .flash { margin: 16px 20px 0; background: #dcfce7; color: #166534; border: 1px solid #6ee7b7; border-radius: 10px; padding: 10px 12px; }
    </style>
</head>
<body>
<header class="top">
    <div>
        <strong>Cliente</strong>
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
<main class="cards">
    <article class="card"><h3>Catalogo</h3><p>Revisa productos y precios de ferreteria.</p></article>
    <article class="card"><h3>Mis pedidos</h3><p>Consulta historial y estado de compras.</p></article>
    <article class="card"><h3>Soporte</h3><p>Solicita ayuda para cotizaciones o entregas.</p></article>
</main>
</body>
</html>
