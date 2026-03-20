<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Clientes</title>
    <style>
        body { font-family: "Instrument Sans", sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 16px 22px; background: #12355b; color: #fff; }
        .container { padding: 20px; }
        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
        .btn { text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; border-radius: 10px; padding: 9px 12px; font-weight: 600; cursor: pointer; }
        .btn-primary { background: #0f766e; color: #fff; border-color: #0f766e; }
        .btn-danger { background: #dc2626; color: #fff; border-color: #dc2626; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #eff6ff; }
        .flash { margin-bottom: 12px; background: #dcfce7; color: #166534; border: 1px solid #86efac; border-radius: 10px; padding: 10px 12px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .empty { padding: 18px; background: #fff; border: 1px dashed #94a3b8; border-radius: 10px; }
        form { display: inline; }
    </style>
</head>
<body>
<header class="header">
    <div>
        <strong>Administrador</strong>
        <div>Gestion de clientes</div>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn" type="submit">Cerrar sesion</button>
    </form>
</header>

<main class="container">
    @if (session('success'))
        <p class="flash">{{ session('success') }}</p>
    @endif

    <div class="toolbar">
        <a class="btn" href="{{ route('admin.dashboard') }}">Volver al panel</a>
        <a class="btn btn-primary" href="{{ route('admin.clientes.create') }}">Nuevo cliente</a>
    </div>

    @if ($clientes->isEmpty())
        <div class="empty">No hay clientes registrados todavia.</div>
    @else
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->id }}</td>
                    <td>{{ $cliente->name }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="{{ route('admin.clientes.show', $cliente) }}">Ver</a>
                            <a class="btn" href="{{ route('admin.clientes.edit', $cliente) }}">Editar</a>
                            <form method="POST" action="{{ route('admin.clientes.destroy', $cliente) }}" onsubmit="return confirm('Se eliminara el cliente. Continuar?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</main>
</body>
</html>
