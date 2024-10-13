<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;
use Illuminate\Support\Facades\Storage;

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

    public function export()
    {
        // Create a new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set the header row
        $sheet->setCellValue('A1', 'Nom');
        $sheet->setCellValue('B1', 'Prénom');
        $sheet->setCellValue('C1', 'Organisation');
        $sheet->setCellValue('D1', 'Titre Emploi');
        $sheet->setCellValue('E1', 'Email');
        $sheet->setCellValue('F1', 'Numéro Tel');
        $sheet->setCellValue('G1', 'Type Pass');
        $sheet->setCellValue('H1', 'Photo de Virement');

        // Retrieve all participants from the database
        $participants = Participant::all();

        // Add participant data to the spreadsheet
        $row = 2; // Start from the second row
        foreach ($participants as $participant) {

            if($participant->type_pass == '1') {
                $type = 'Guest';
            } else if($participant->type_pass == '2') {
                $type = 'Attendee';
            } else if($participant->type_pass == '3') {
                $type = 'Premium';
            } else if($participant->type_pass == '4') {
                $type = 'VIP';
            }
            $sheet->setCellValue('A' . $row, $participant->nom);
            $sheet->setCellValue('B' . $row, $participant->prenom);
            $sheet->setCellValue('C' . $row, $participant->organisation);
            $sheet->setCellValue('D' . $row, $participant->titre_emploi);
            $sheet->setCellValue('E' . $row, $participant->email);
            $sheet->setCellValue('F' . $row, $participant->numero_tel);
            $sheet->setCellValue('G' . $row, $type);
            $sheet->setCellValue('H' . $row, $participant->photo_de_virement);
            $row++;
        }

        // Set the filename
        $filename = 'participants_' . date('Y-m-d') . '.xlsx';
        $directory = storage_path('app/exports/');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true); // Create the directory with appropriate permissions
        }
        // Create the writer
        $writer = new Xlsx($spreadsheet);

        // Save the file to the storage directory
        $filePath = storage_path('app/exports/' . $filename); // Corrected file path
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath); // Save the file

        // Return a response to allow download
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

}

