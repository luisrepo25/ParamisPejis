<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminClienteCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_clientes(): void
    {
        $admin = User::factory()->administrador()->create();

        $this->actingAs($admin)
            ->post(route('admin.clientes.store'), [
                'name' => 'Cliente Nuevo',
                'email' => 'cliente.nuevo@test.com',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.clientes.index'));

        $cliente = User::where('email', 'cliente.nuevo@test.com')->firstOrFail();

        $this->assertSame(User::ROLE_CLIENTE, $cliente->role);

        $this->actingAs($admin)
            ->put(route('admin.clientes.update', $cliente), [
                'name' => 'Cliente Editado',
                'email' => 'cliente.editado@test.com',
                'password' => '',
            ])
            ->assertRedirect(route('admin.clientes.index'));

        $cliente->refresh();

        $this->assertSame('Cliente Editado', $cliente->name);
        $this->assertSame('cliente.editado@test.com', $cliente->email);

        $this->actingAs($admin)
            ->delete(route('admin.clientes.destroy', $cliente))
            ->assertRedirect(route('admin.clientes.index'));

        $this->assertDatabaseMissing('users', ['id' => $cliente->id]);
    }

    public function test_non_admin_cannot_access_admin_clientes_routes(): void
    {
        $vendedor = User::factory()->vendedor()->create();

        $this->actingAs($vendedor)
            ->get(route('admin.clientes.index'))
            ->assertStatus(403);
    }
}
