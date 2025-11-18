<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Affiche le formulaire d'inscription.
     */
    public function create()
    {
        return view('pages.inscription'); // le nom de ta vue Blade
    }

    /**
     * Enregistre un nouvel étudiant dans la base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:etudiants,email',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'required|date',
            'cours' => 'required|string|max:255',
            'niveau' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
        ]);

        Etudiant::create($validated);

        return redirect()->back()->with('success', 'Étudiant inscrit avec succès 🎓');
    }

    /**
     * Liste tous les étudiants (page admin).
     */
    public function index()
    {
      $etudiants = Etudiant::all();
        return view('pages.etudiant', compact('etudiants'));
    }
}
