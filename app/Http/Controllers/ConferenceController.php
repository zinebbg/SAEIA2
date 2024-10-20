<?php

namespace App\Http\Controllers;

use App\Models\Conferenciers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class ConferenceController extends Controller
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
            'Email' => [
                'required',
                'email',
                'max:100', // Ensure unique email
            ],
            'Affiliation' => 'required|string|max:150',
            'poste' => 'required|string|max:150',
            'abstract' => 'required|string|max:5000',
            'Phone' => [
                'required',
                'string',
                'regex:/^[0-9]{9}$/'
            ],
            'photo' => [
                'required',
                'mimes:jpeg,png,jpg',
                'max:2048' // 2MB limit
            ],
        ], [
            'Nom.required' => __('messages.validation.Nom.required'),
            'Nom.regex' => __('messages.validation.Nom.regex'),
            'Prenom.required' => __('messages.validation.Prenom.required'),
            'Prenom.regex' => __('messages.validation.Prenom.regex'),
            'Email.required' => __('messages.validation.Email.required'),
            'Email.email' => __('messages.validation.Email.email'),
            'Affiliation.required' =>  __('messages.validation.Affiliation.required'),
            'poste.required' =>  __('messages.validation.poste.required'),
            'abstract.required' =>  __('messages.validation.abstract.required'),
            'Phone.required' => __('messages.validation.Phone.required'),
            'photo.required' => __('messages.validation.virement_inscription.required'),
            'photo.mimes' => __('messages.validation.virement_inscription.mimes'),
            'photo.max' => __('messages.validation.virement_inscription.max'),
        ]);

        if ($validator->fails()) {
            // Redirect back with errors and scroll to the form section
            $url =  '/conferencier#formulaire';
            return Redirect::to($url)
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $request->all();

        if ($request->hasFile('photo')) {
            $filePath = $request->file('photo')->store('uploads/conferenciers', 'public');
            $validatedData['photo'] = $filePath;
        }

        // Store the validated data in the database
        Conferenciers::create([
            'nom' => $validatedData['Nom'],
            'prenom' => $validatedData['Prenom'],
            'email' => $validatedData['Email'],
            'affiliation' => $validatedData['Affiliation'],
            'poste' => $validatedData['poste'],
            'abstract' => $validatedData['abstract'],
            'numero_tel' => $validatedData['Phone'] ? preg_replace('/.*\((.*?)\).*/', '$1', $validatedData['country_code']) . $validatedData['Phone'] : null,
            'photo' => $validatedData['photo'],
        ]);
        return redirect()->route('confirmation')->with('success', 'Conférencier enregistré avec succès.');
    }
}
