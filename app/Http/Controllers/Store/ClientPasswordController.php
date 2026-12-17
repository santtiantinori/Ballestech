<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ClientPasswordController extends Controller
{
    public function request()
    {
        return view('store.auth.password');
    }

    public function email(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'string', 'email', 'max:255']]);

        Password::broker('clients')->sendResetLink($data + ['is_active' => true]);

        return back()->with('status', 'Si el correo corresponde a una cuenta activa, vas a recibir un enlace para cambiar la contraseña.');
    }

    public function edit(Request $request, string $token)
    {
        return view('store.auth.password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $status = Password::broker('clients')->reset($data + ['is_active' => true], function (Client $client, string $password) {
            $client->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($client));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('store.login')->with('success', 'Tu contraseña se actualizó. Ya podés iniciar sesión.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'El enlace no es válido o venció. Solicitá uno nuevo.']);
    }
}
