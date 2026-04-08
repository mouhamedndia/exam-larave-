<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) return $this->redirectParRole();
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'L\'adresse email est obligatoire.',
            'email.email'       => 'Format d\'email invalide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (!Auth::user()->actif) {
                Auth::logout();
                return back()->withErrors(['email' => 'Votre compte est désactivé. Contactez l\'administrateur.']);
            }

            return $this->redirectParRole();
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Vous avez été déconnecté.');
    }

    private function redirectParRole()
    {
        return match(Auth::user()->role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'policier'  => redirect()->route('agent.dashboard'),
            'urbanisme' => redirect()->route('agent.dashboard'),
            'commerce'  => redirect()->route('agent.dashboard'),
            default     => redirect()->route('demandeur.dashboard'),
        };
    }
}
