<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::paginate(30); // Adjust the number per page as needed
        return view('participants.index', compact('participants'));
    }
    public function edit($id)
    {
        $participant = Participant::findOrFail($id);
        return view('participants.edit', compact('participant'));
    }
    public function update(Request $request, $id)
    {


        // Find the participant by ID and update the data
        $participant = Participant::findOrFail($id);
        $participant->update($request->only(['nom', 'prenom', 'organisation', 'titre_emploi', 'email', 'numero_tel', 'type_pass']));

        // Redirect back to the participants index with a success message
        return redirect()->route('participants.index')->with('success', 'Participant updated successfully.');

    }


    public function destroy($id)
    {
        $participant = Participant::findOrFail($id);
        $participant->delete();

        return redirect()->route('participants.index')->with('success', 'Participant deleted successfully.');
    }
}
namespace App\Http\Controllers;
