<?php

namespace App\Http\Controllers;

use App\Models\Sponsor; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
class FormSponsorController extends Controller
{
   public function submit(Request $request)
{
    // Create a validator instance
    $validator = Validator::make($request->all(), [
        'Nom' => [
            'required', 
            'string', 
            'max:50',
            'regex:/^[\pL\s\-]+$/u' // Allows letters, spaces, and hyphens
        ],
        'Prenom' => [
            'required', 
            'string', 
            'max:50',
            'regex:/^[\pL\s\-]+$/u' // Allows letters, spaces, and hyphens
        ],
        'Entreprise' => 'required|string|max:150',
        'TitreEmploi' => 'required|string|max:150',
        'Email' => [
            'required', 
            'email', 
            'max:80', // Ensures unique email in the `sponsors` table
        ],
        'Phone' => [
            'required', 
            'string', 
            'regex:/^[0-9]{9}$/' // Ensures exactly 10 digits
        ],
        'sponsoring_type' => [
            'required', 
            'string', 
            'in:1,2,3'
        ],
        'virement_sponsor' => [
            'required', 
            'image', 
            'mimes:jpeg,png,jpg', 
            'max:2048' // 2MB limit
        ],
    ], [
        'Nom.required' => __('messages.validation.Nom.required'),
        'Nom.regex' => __('messages.validation.Nom.regex'),
        'Prenom.required' => __('messages.validation.Prenom.required'),
        'Prenom.regex' => __('messages.validation.Prenom.regex'),
        'Entreprise.required' => __('messages.validation.Entreprise.required'),
        'TitreEmploi.required' => __('messages.validation.TitreEmploi.required'),
        'Email.required' => __('messages.validation.Email.required'),
        'Email.email' => __('messages.validation.Email.email'),
        'Email.unique' => __('messages.validation.Email.unique'),
        'Phone.required' => __('messages.validation.Phone.required'),
        'Phone.regex' => __('messages.validation.Phone.regex'),
        'virement_sponsor.required' => __('messages.validation.virement_inscription.required'),
        'virement_sponsor.mimes' => __('messages.validation.virement_inscription.mimes'),
        'virement_sponsor.max' => __('messages.validation.virement_inscription.max'),
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        // Redirect back with errors and scroll to the form section
        $url = '/sponsor#formulaire';
        return Redirect::to($url)
            ->withErrors($validator)
            ->withInput();
    }

    // Handle file upload to 'uploads' directory
    $validatedData = $request->all(); // Get all request data
    if ($request->hasFile('virement_sponsor')) {
        $filePath = $request->file('virement_sponsor')->store('uploads/sponsor', 'public');
        $validatedData['photo_de_virement'] = $filePath; // Store the file path
    }

    // Insert the validated data into the database
    Sponsor::create([
        'nom' => $validatedData['Nom'],
        'prenom' => $validatedData['Prenom'],
        'entreprise' => $validatedData['Entreprise'],
        'titre_emploi' => $validatedData['TitreEmploi'],
        'email' => $validatedData['Email'],
        'numero_tel' => $validatedData['Phone'],
        'type_sponsoring' => $validatedData['sponsoring_type'],
        'photo_de_virement' => $validatedData['photo_de_virement'] ?? null, // Handle optional file upload
    ]);



        return redirect()->route('confirmationSponsoring')->with('success', 'Sponsor data stored successfully.');

    }
}