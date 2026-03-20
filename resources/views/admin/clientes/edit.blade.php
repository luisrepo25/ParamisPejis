<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <style>
        body { font-family: "Instrument Sans", sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        .wrap { max-width: 620px; margin: 30px auto; background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 12px 30px rgba(2, 6, 23, .08); }
        .field { display: grid; gap: 8px; margin-bottom: 14px; }
        label { font-weight: 600; }
        input { border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; }
        .actions { display: flex; gap: 8px; margin-top: 14px; }
        .btn { text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; border-radius: 10px; padding: 9px 12px; font-weight: 600; }
        .btn-primary { background: #0f766e; color: #fff; border-color: #0f766e; }
        .error { color: #dc2626; }
    </style>
</head>
<body>
<section class="wrap">
    <h1>Editar cliente #{{ $cliente->id }}</h1>
    <p>Actualiza los datos del cliente seleccionado.</p>

    <form method="POST" action="{{ route('admin.clientes.update', $cliente) }}">
        @method('PUT')
        @include('admin.clientes._form')
    </form>
</section>
</body>
</html>
