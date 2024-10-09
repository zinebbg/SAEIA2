<?php

namespace App\Http\Controllers;

use App\Models\Participant; // Ensure to import the model
use Illuminate\Http\Request;

class FormInscritController extends Controller
{
    public function submit(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'Nom' => 'required|string|max:50',
            'Prenom' => 'required|string|max:50',
            'Entreprise' => 'required|string|max:150',
            'TitreEmploi' => 'required|string|max:150',
            'Email' => 'required|email|max:100',
            'Phone' => 'nullable|string|max:20',
            'pass_type' => 'required|string|max:20',
            'virement_inscription' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048', // Example for file validation
        ]);

        // Handle file upload to 'uploads' directory
        if ($request->hasFile('virement_inscription')) {
            $filePath = $request->file('virement_inscription')->store('uploads', 'public');
            $validatedData['photo_de_virement'] = $filePath; // Store the file path
        }

        // Insert the validated data into the database
        Participant::create([
            'nom' => $validatedData['Nom'],
            'prenom' => $validatedData['Prenom'],
            'organisation' => $validatedData['Entreprise'],
            'titre_emploi' => $validatedData['TitreEmploi'],
            'email' => $validatedData['Email'],
            'numero_tel' => $validatedData['Phone'],
            'type_pass' => $validatedData['pass_type'],
            'photo_de_virement' => $validatedData['photo_de_virement'],
        ]);

        // Redirect to the confirmation page
        return redirect()->route('form.confirmation')->with('success', 'Participant data stored successfully.');
    }
}
