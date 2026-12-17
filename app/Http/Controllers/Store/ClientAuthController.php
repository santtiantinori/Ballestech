<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientAuthController extends Controller
{
    /**
     * Mostrar formulario de login.
     */
    public function loginForm()
    {
        return view('store.auth.login');
    }

    /**
     * Mostrar formulario de registro.
     */
    public function registerForm()
    {
        return view('store.auth.register');
    }

    /**
     * Registrar un nuevo cliente.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|unique:clients,email',
            'dni' => 'required|max:20|unique:clients,dni',
            'password' => 'required|min:8|confirmed',
        ]);

        Client::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'dni' => $request->dni,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return redirect()
            ->route('store.login')
            ->with('success', 'Cuenta creada correctamente.');
    }

    /**
     * Iniciar sesión.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials['is_active'] = true;
        
        if (Auth::guard('client')->attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()
            ->route('store.home')
            ->with('success', '¡Bienvenido nuevamente!');

            return redirect()->route('store.home');
        }

            return back()->withErrors([
            'email' => 'Email o contraseña incorrectos.',
        ]);
    }

    /**
     * Cerrar sesión.
     */
    public function logout(Request $request)
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('store.home');
    }
}