<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conferenciers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;
use Illuminate\Support\Facades\Storage;
class ConferencierController extends Controller
{
    public function index()
    {
        $conferenciers = Conferenciers::paginate(30); // Adjust the number per page as needed
        return view('conferenciers.index', compact('conferenciers'));
    }
    public function edit($id)
    {
        $conferencier = Conferenciers::findOrFail($id);
        return view('conferenciers.edit', compact('conferencier'));
    }
    public function update(Request $request, $id)
    {


        // Find the conferencier by ID and update the data
        $conferencier = Conferenciers::findOrFail($id);
        $conferencier->update($request->only([ 'nom','prenom','email','affiliation', 'poste','abstract','numero_tel','photo',]));

        // Redirect back to the conferenciers index with a success message
        return redirect()->route('conferenciers.index')->with('success', 'Conferencier updated successfully.');

    }


    public function destroy($id)
    {
        $conferencier = Conferenciers::findOrFail($id);
        $conferencier->delete();

        return redirect()->route('conferenciers.index')->with('success', 'Conferencier deleted successfully.');
    }

    public function export()
    {
        // Create a new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set the header row
        $sheet->setCellValue('A1', 'Nom');
        $sheet->setCellValue('B1', 'Prénom');
        $sheet->setCellValue('C1', 'Affiliation');
        $sheet->setCellValue('D1', 'Poste');
        $sheet->setCellValue('E1', 'Biographie');
        $sheet->setCellValue('F1', 'Email');
        $sheet->setCellValue('G1', 'Numéro Tel');
        $sheet->setCellValue('H1', 'Photo professionnelle');

        // Retrieve all conferenciers from the database
        $conferenciers = Conferenciers::all();

        // Add conferencier data to the spreadsheet
        $row = 2; // Start from the second row
        foreach ($conferenciers as $conferencier) {

           
            $sheet->setCellValue('A' . $row, $conferencier->nom);
            $sheet->setCellValue('B' . $row, $conferencier->prenom);
            $sheet->setCellValue('C' . $row, $conferencier->affiliation);
            $sheet->setCellValue('D' . $row, $conferencier->poste);
            $sheet->setCellValue('E' . $row, $conferencier->abstract);
            $sheet->setCellValue('F' . $row, $conferencier->email);
            $sheet->setCellValue('G'. $row, $conferencier->numero_tel);
            $sheet->setCellValue('H' . $row, $conferencier->photo);
            $row++;
        }

        // Set the filename
        $filename = 'conferenciers_' . date('Y-m-d') . '.xlsx';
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
