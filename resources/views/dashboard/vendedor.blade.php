<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Vendedor</title>
    <style>
        body { font-family: "Instrument Sans", sans-serif; margin: 0; background: #fffaf3; color: #3f2d1b; }
        .top { display: flex; justify-content: space-between; align-items: center; padding: 18px 24px; background: linear-gradient(90deg, #af5a00, #f59e0b); color: #fff7ed; }
        .content { padding: 20px; display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .tile { background: #fff; border: 1px solid #f6d5ad; border-radius: 14px; padding: 16px; }
        .logout { border: none; border-radius: 10px; padding: 10px 12px; cursor: pointer; background: #1f2937; color: #fff; }
        .flash { margin: 16px 20px 0; background: #ecfeff; color: #155e75; border: 1px solid #67e8f9; border-radius: 10px; padding: 10px 12px; }
    </style>
</head>
<body>
<header class="top">
    <div>
        <strong>Vendedor</strong>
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
<main class="content">
    <section class="tile"><h3>Nueva venta</h3><p>Registra ventas de mostrador y pedidos.</p></section>
    <section class="tile"><h3>Consulta de stock</h3><p>Verifica existencia para atencion rapida.</p></section>
    <section class="tile"><h3>Clientes frecuentes</h3><p>Historial de compras para sugerencias.</p></section>
</main>
</body>
</html>
