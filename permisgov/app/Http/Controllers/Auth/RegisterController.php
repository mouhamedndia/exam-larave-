<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('demandeur.dashboard');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'prenom'    => 'required|string|max:100',
            'nom'       => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:20',
            'adresse'   => 'required|string|max:255',
            'password'  => 'required|string|min:8|confirmed',
            'cgu'       => 'accepted',
        ], [
            'prenom.required'    => 'Le prénom est obligatoire.',
            'nom.required'       => 'Le nom est obligatoire.',
            'email.required'     => 'L\'email est obligatoire.',
            'email.unique'       => 'Cette adresse email est déjà utilisée.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'adresse.required'   => 'L\'adresse est obligatoire.',
            'password.required'  => 'Le mot de passe est obligatoire.',
            'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'cgu.accepted'       => 'Vous devez accepter les conditions d\'utilisation.',
        ]);

        $user = User::create([
            'prenom'    => $request->prenom,
            'nom'       => $request->nom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'adresse'   => $request->adresse,
            'password'  => Hash::make($request->password),
            'role'      => 'demandeur',
            'actif'     => true,
        ]);

        Auth::login($user);

        return redirect()->route('demandeur.dashboard')
            ->with('success', 'Bienvenue '.$user->prenom.' ! Votre compte a été créé avec succès.');
    }
}
