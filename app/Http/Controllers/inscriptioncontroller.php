<?php




namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;

class inscriptionController extends Controller
{
    public function store(Request $request)
    {
        // Exemple de validation simple
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // Traitement ou enregistrement de l'utilisateur ici...

        return redirect()->route('pages.inscription')->with('success', 'Inscription réussie !');
    }

    public function create()
    {
        return view('pages.inscription');
    }
}
