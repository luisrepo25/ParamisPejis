<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Cliente</title>
    <style>
        body { font-family: "Instrument Sans", sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        .wrap { max-width: 720px; margin: 30px auto; background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 12px 30px rgba(2, 6, 23, .08); }
        .row { display: grid; grid-template-columns: 180px 1fr; gap: 8px; padding: 10px 0; border-bottom: 1px solid #e2e8f0; }
        .label { font-weight: 700; color: #334155; }
        .toolbar { margin-top: 18px; display: flex; gap: 8px; }
        .btn { text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; border-radius: 10px; padding: 9px 12px; font-weight: 600; }
        .btn-primary { background: #0f766e; color: #fff; border-color: #0f766e; }
    </style>
</head>
<body>
<section class="wrap">
    <h1>Detalle de cliente</h1>

    <div class="row"><span class="label">ID</span><span>{{ $cliente->id }}</span></div>
    <div class="row"><span class="label">Nombre</span><span>{{ $cliente->name }}</span></div>
    <div class="row"><span class="label">Correo</span><span>{{ $cliente->email }}</span></div>
    <div class="row"><span class="label">Rol</span><span>{{ ucfirst($cliente->role) }}</span></div>
    <div class="row"><span class="label">Creado</span><span>{{ $cliente->created_at?->format('Y-m-d H:i') }}</span></div>

    <div class="toolbar">
        <a class="btn" href="{{ route('admin.clientes.index') }}">Volver</a>
        <a class="btn btn-primary" href="{{ route('admin.clientes.edit', $cliente) }}">Editar</a>
    </div>
</section>
</body>
</html>
