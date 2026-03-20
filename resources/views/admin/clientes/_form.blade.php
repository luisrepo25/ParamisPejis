@csrf

<div class="field">
    <label for="name">Nombre</label>
    <input id="name" type="text" name="name" value="{{ old('name', $cliente->name ?? '') }}" required>
    @error('name')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="field">
    <label for="email">Correo</label>
    <input id="email" type="email" name="email" value="{{ old('email', $cliente->email ?? '') }}" required>
    @error('email')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="field">
    <label for="password">{{ isset($cliente) ? 'Nueva contrasena (opcional)' : 'Contrasena' }}</label>
    <input id="password" type="password" name="password" {{ isset($cliente) ? '' : 'required' }}>
    @error('password')
        <small class="error">{{ $message }}</small>
    @enderror
</div>

<div class="actions">
    <button class="btn btn-primary" type="submit">Guardar</button>
    <a class="btn" href="{{ route('admin.clientes.index') }}">Cancelar</a>
</div>
