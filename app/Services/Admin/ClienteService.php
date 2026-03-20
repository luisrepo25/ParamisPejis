<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ClienteService
{
    public function getAllClientes(): Collection
    {
        return User::query()
            ->where('role', User::ROLE_CLIENTE)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @param  array{name:string,email:string,password:string}  $data
     */
    public function createCliente(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_CLIENTE,
        ]);
    }

    /**
     * @param  array{name:string,email:string,password?:string|null}  $data
     */
    public function updateCliente(User $cliente, array $data): User
    {
        $this->ensureClienteRole($cliente);

        $cliente->name = $data['name'];
        $cliente->email = $data['email'];

        if (! empty($data['password'])) {
            $cliente->password = $data['password'];
        }

        $cliente->save();

        return $cliente;
    }

    public function deleteCliente(User $cliente): void
    {
        $this->ensureClienteRole($cliente);

        $cliente->delete();
    }

    public function ensureClienteRole(User $user): void
    {
        abort_unless($user->hasRole(User::ROLE_CLIENTE), 404);
    }
}
