<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'date_naissance',
        'cours',
        'niveau',
        'adresse',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_naissance' => 'date',
    ];

    /**
     * Validation des règles pour l'inscription
     *
     * @return array
     */
    public static function validationRules()
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'required|date',
            'cours' => 'required|string|max:255',
            'niveau' => 'required|string|in:debutant,intermediaire,avance',
            'adresse' => 'nullable|string|max:500',
        ];
    }

    /**
     * Messages de validation personnalisés
     *
     * @return array
     */
    public static function validationMessages()
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.date' => 'La date de naissance doit être une date valide.',
            'cours.required' => 'Le cours est obligatoire.',
            'niveau.required' => 'Le niveau est obligatoire.',
            'niveau.in' => 'Le niveau doit être débutant, intermédiaire ou avancé.',
        ];
    }
}
