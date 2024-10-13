<?php

namespace App\Http\Controllers;


use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Storage;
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


    public function export()
    {
        // Create a new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set the header row
        $sheet->setCellValue('A1', 'Nom');
        $sheet->setCellValue('B1', 'Prénom');
        $sheet->setCellValue('C1', 'Entreprise');
        $sheet->setCellValue('D1', 'Titre Emploi');
        $sheet->setCellValue('E1', 'Email');
        $sheet->setCellValue('F1', 'Numéro Tel');
        $sheet->setCellValue('G1', 'Type Sponsoring');
        $sheet->setCellValue('H1', 'Photo de Virement');

        // Retrieve all sponsors from the database
        $sponsors = Sponsor::all();

        // Add sponsor data to the spreadsheet
        $row = 2; // Start from the second row
        foreach ($sponsors as $sponsor) {
            if($sponsor->type_sponsoring == '1') {
                $type = 'Business';
            } else if($sponsor->type_sponsoring == '2') {
                $type = 'Silver';
            } else if($sponsor->type_sponsoring == '3') {
                $type = 'Gold';
            }
            $sheet->setCellValue('A' . $row, $sponsor->nom);
            $sheet->setCellValue('B' . $row, $sponsor->prenom);
            $sheet->setCellValue('C' . $row, $sponsor->entreprise);
            $sheet->setCellValue('D' . $row, $sponsor->titre_emploi);
            $sheet->setCellValue('E' . $row, $sponsor->email);
            $sheet->setCellValue('F' . $row, $sponsor->numero_tel);
            $sheet->setCellValue('G' . $row, $type);
            $sheet->setCellValue('H' . $row, $sponsor->photo_de_virement);
            $row++;
        }

        // Set the filename
        $filename = 'sponsors_' . date('Y-m-d') . '.xlsx';

        // Save the file to the storage directory
        $filePath = storage_path('app/exports/' . $filename); // Corrected file path
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath); // Save the file

        // Correctly use the file path for download
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}

