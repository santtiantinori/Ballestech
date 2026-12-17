<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('store.login');
        }

        $client = Auth::guard('client')->user();

        return view('store.profile', compact('client'));
    }

    public function update(Request $request)
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('store.login');
        }

        $client = Auth::guard('client')->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'last_name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('clients', 'email')->ignore($client->id),
            ],

            'dni' => [
                'required',
                'string',
                'max:20',
                Rule::unique('clients', 'dni')->ignore($client->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
        ]);

        $client->update($data);

        return back()->with(
            'success',
            'Tus datos fueron actualizados correctamente.'
        );
    }

    public function updatePassword(Request $request)
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('store.login');
        }

        $client = Auth::guard('client')->user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, $client->password)) {
            return back()->withErrors([
                'current_password' => 'La contraseña actual no es correcta.',
            ]);
        }

        $client->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with(
            'success',
            'Contraseña actualizada correctamente.'
        );
    }
}