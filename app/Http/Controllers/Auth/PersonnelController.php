<?php

namespace App\Http\Controllers\Auth;

use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PersonnelExport;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Carbon\Carbon;


class PersonnelController extends Controller
{
    public function exportCsv()
{
    $filename = 'personnel.csv';
    $personnel = Personnel::all();

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate",
        "Expires" => "0"
    ];

    $columns = ['AFP No', 'Rank', 'Last Name', 'First Name', 'Sex', 'Date Assigned'];

    $callback = function() use ($personnel, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($personnel as $p) {
            fputcsv($file, [
                $p->afp_no,
                $p->rank,
                $p->last_name,
                $p->first_name,
                $p->sex,
                $p->assignment_date,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    public function index()
    {
        $personnel = Personnel::all();
        return view('personnel.index', compact('personnel'));
    }

    public function create()
    {
        return view('personnel.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        // Add validation for other fields as needed
    ]);

    $personnel = new Personnel();

    // Assign other personnel fields
    $personnel->first_name = $request->first_name;
    // ...

    if ($request->hasFile('photo')) {
    $path = $request->file('photo')->store('photos', 'public');
    $personnel->photo = $path;
     $photoName = time() . '.' . $request->photo->extension();
    $request->photo->move(public_path('images'), $photoName);
    $personnel->photo = $photoName;
}


    $personnel->save();

    return redirect()->route('personnel.index')->with('success', 'Personnel added.');
}


    public function edit(Personnel $personnel)
    {
        return view('personnel.edit', compact('personnel'));
    }

    public function update(Request $request, $id)
{
    $personnel = Personnel::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'rank' => 'nullable|string',
        'sex' => 'nullable|string',
        'birthdate' => 'nullable|date',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        // Add other validation rules
    ]);

    // Update fields
    $personnel->fill($validated);

    // Handle image replacement
    if ($request->hasFile('photo')) {
    $path = $request->file('photo')->store('photos', 'public');
    $personnel->photo = $path;
     $photoName = time() . '.' . $request->photo->extension();
    $request->photo->move(public_path('images'), $photoName);
    $personnel->photo = $photoName;
}


    $personnel->save();

    return redirect()->route('personnel.index')->with('success', 'Personnel updated successfully.');
}


    public function destroy(Personnel $personnel)
    {
        if ($personnel->photo) {
            Storage::disk('public')->delete($personnel->photo);
        }

        $personnel->delete();

        return redirect()->route('personnel.index')->with('success', 'Personnel deleted.');
    }

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;


    public function exportPDF()
{
    $personnels = \App\Models\Personnel::all();
    $date = now()->format('Y-m-d');

    $pdf = Pdf::loadView('personnel.pdf', compact('personnels'));
    return $pdf->download("personnel_export_$date.pdf");
}

    public function exportExcel(): StreamedResponse
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $headers = ['Photo', 'Name', 'Rank', 'Assignment Date', 'Unit', 'Position', 'CODENAME', 'Sex', 'Birthday'];
    foreach ($headers as $col => $header) {
        $sheet->setCellValueByColumnAndRow($col + 1, 1, $header);
    }

    $personnels = \App\Models\Personnel::all();
    $row = 2;

    foreach ($personnels as $p) {
        // Insert image if exists
        if ($p->photo && Storage::disk('public')->exists('photos/' . $p->photo)) {
            $drawing = new Drawing();
            $drawing->setName('Photo');
            $drawing->setPath(storage_path('app/public/photos/' . $p->photo));
            $drawing->setHeight(50);
            $drawing->setCoordinates('A' . $row);
            $drawing->setOffsetX(5);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($sheet);
            $sheet->getRowDimension($row)->setRowHeight(60);
        }

        // Set other data
        $sheet->setCellValue('B' . $row, $p->name);
        $sheet->setCellValue('C' . $row, $p->rank);
        $sheet->setCellValue('D' . $row, $p->assignment_date);
        $sheet->setCellValue('E' . $row, $p->unit);
        $sheet->setCellValue('F' . $row, $p->position);
        $sheet->setCellValue('G' . $row, $p->codename);
        $sheet->setCellValue('H' . $row, $p->sex);
        $sheet->setCellValue('I' . $row, $p->birthday);
        $row++;
    }

    $writer = new Xlsx($spreadsheet);
    $date = Carbon::now()->format('Y-m-d');
    $fileName = "personnel_export_$date.xlsx";

    return response()->streamDownload(function () use ($writer) {
        $writer->save('php://output');
    }, $fileName);
}


}
