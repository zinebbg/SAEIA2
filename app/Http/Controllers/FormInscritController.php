<?php

namespace App\Http\Controllers;

use App\Models\Participant; // Ensure to import the model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
class FormInscritController extends Controller
{
    public function submit(Request $request)
    {
        // Validate the incoming request data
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
                'max:100',
                'unique:users,email', // Ensures unique email in the `users` table
            ],
            'Phone' => [
                'nullable',
                'string',
                'regex:/^[0-9]{9}$/' // Ensures exactly 10 digits
            ],
            'pass_type' => [
                'required',
                'string',
                'in:Pass Guest,Pass Attendee,Pass Premium,Pass Elite' // Restrict to specific values
            ],
            'virement_inscription' => [
                'required',
                'mimes:jpeg,png,jpg,pdf',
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
            'Phone.regex' => __('messages.validation.Phone.regex'),
            'virement_inscription.required' => __('messages.validation.virement_inscription.required'),
            'virement_inscription.mimes' => __('messages.validation.virement_inscription.mimes'),
            'virement_inscription.max' => __('messages.validation.virement_inscription.max'),
        ]);




        if ($validator->fails()) {
            // Redirect back with errors and scroll to the form section
            $url =  '/inscription#formulaire';
            return Redirect::to($url)
                ->withErrors($validator)
                ->withInput();
        }
        $validatedData = $request->all(); // Get all request data
        if ($request->hasFile('virement_inscription')) {
            $filePath = $request->file('virement_inscription')->store('uploads/participant', 'public');
            $validatedData['photo_de_virement'] = $filePath; // Store the file path
        }
        // Insert the validated data into the database
        Participant::create([
            'nom' => $validatedData['Nom'],
            'prenom' => $validatedData['Prenom'],
            'organisation' => $validatedData['Entreprise'],
            'titre_emploi' => $validatedData['TitreEmploi'],
            'email' => $validatedData['Email'],
            'numero_tel' => preg_replace('/.*\((.*?)\).*/', '$1', $validatedData['country_code']) . $validatedData['Phone'],
            'type_pass' => $validatedData['pass_type'],
            'photo_de_virement' => $validatedData['photo_de_virement'],
        ]);

        // Redirect to the confirmation page
        return redirect()->route('confirmation')->with('success', 'Participant data stored successfully.');
    }

}
