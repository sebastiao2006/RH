<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Mostra o formulário de definições */
    public function index()
    {
        return view('settings.index', ['user' => Auth::user()]);
    }

    /** Atualiza o nome e/ou email */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success_profile', 'Perfil atualizado com sucesso.');
    }

    /** Atualiza a palavra-passe */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', function ($attr, $value, $fail) use ($user) {
                if (!Hash::check($value, $user->password)) {
                    $fail('A palavra-passe atual está incorreta.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ]);

        $user->password       = Hash::make($request->password);
        $user->is_first_login = false; // já não é o primeiro login
        $user->save();

        return back()->with('success_password', 'Palavra-passe alterada com sucesso.');
    }

    /**
     * Guarda tudo de uma só vez (usado no primeiro login obrigatório).
     * Redireciona para o dashboard após concluir.
     */
    public function completeSetup(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['required', function ($attr, $value, $fail) use ($user) {
                if (!Hash::check($value, $user->password)) {
                    $fail('A palavra-passe atual está incorreta.');
                }
            }],
            'password'         => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ]);

        $user->name           = $request->name;
        $user->email          = $request->email;
        $user->password       = Hash::make($request->password);
        $user->is_first_login = false;
        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'Conta configurada! Bem-vindo ao sistema.');
    }

    
}
