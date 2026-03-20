<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no son correctas.'])
                ->withInput($request->only('email', 'remember'));
        }

        $request->session()->regenerate();

        $user = $request->user();

            if (! $user) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'No fue posible iniciar sesion.'])
                ->withInput($request->only('email', 'remember'));
        }

            return redirect()
                ->route($this->dashboardRouteForRole($user->role))
                ->with('success', $this->successMessageForRole($user->role, $user->name));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function dashboardRouteForRole(string $role): string
    {
        return match ($role) {
            User::ROLE_ADMINISTRADOR => 'admin.dashboard',
            User::ROLE_VENDEDOR => 'vendedor.dashboard',
            default => 'cliente.dashboard',
        };
    }

    private function successMessageForRole(string $role, string $name): string
    {
        return match ($role) {
            User::ROLE_ADMINISTRADOR => "Bienvenido $name. Has ingresado como administrador.",
            User::ROLE_VENDEDOR => "Bienvenido $name. Has ingresado como vendedor.",
            default => "Bienvenido $name. Has ingresado como cliente.",
        };
    }
}
