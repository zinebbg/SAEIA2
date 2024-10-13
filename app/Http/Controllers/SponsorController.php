<?php

namespace App\Http\Controllers;


use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class SponsorController extends Controller
{
    public function index()
    {
        $sponsors = Sponsor::paginate(30); // Adjust the number per page as needed
        return view('sponsors.index', compact('sponsors'));
    }

    public function edit($id)
    {
        $sponsor = Sponsor::findOrFail($id);
        return view('sponsors.edit', compact('sponsor'));
    }

    public function update(Request $request, $id)
    {


        // Find the sponsor by ID and update the data
        $sponsor = Sponsor::findOrFail($id);
        $sponsor->update($request->only(['nom', 'prenom', 'entreprise', 'titre_emploi', 'email', 'numero_tel', 'type_sponsoring']));

        // Redirect back to the sponsors index with a success message
        return redirect()->route('sponsors.index')->with('success', 'Sponsor updated successfully.');

    }


    public function destroy($id)
    {
        $sponsor = Sponsor::findOrFail($id);
        $sponsor->delete();

        return redirect()->route('sponsors.index')->with('success', 'Sponsor deleted successfully.');
    }
}

