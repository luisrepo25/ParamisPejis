<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreClienteRequest;
use App\Http\Requests\Admin\UpdateClienteRequest;
use App\Models\User;
use App\Services\Admin\ClienteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function __construct(private readonly ClienteService $clienteService)
    {
    }

    public function index(): View
    {
        $clientes = $this->clienteService->getAllClientes();

        return view('admin.clientes.index', compact('clientes'));
    }

    public function create(): View
    {
        return view('admin.clientes.create');
    }

    public function store(StoreClienteRequest $request): RedirectResponse
    {
        $this->clienteService->createCliente($request->validated());

        return redirect()
            ->route('admin.clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function show(User $cliente): View
    {
        $this->clienteService->ensureClienteRole($cliente);

        return view('admin.clientes.show', compact('cliente'));
    }

    public function edit(User $cliente): View
    {
        $this->clienteService->ensureClienteRole($cliente);

        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(UpdateClienteRequest $request, User $cliente): RedirectResponse
    {
        $this->clienteService->updateCliente($cliente, $request->validated());

        return redirect()
            ->route('admin.clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(User $cliente): RedirectResponse
    {
        $this->clienteService->deleteCliente($cliente);

        return redirect()
            ->route('admin.clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
