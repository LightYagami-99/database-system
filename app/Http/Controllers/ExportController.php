<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportPDF()
    {
        $personnel = Personnel::all();
        $pdf = Pdf::loadView('personnel.pdf', compact('personnel'));
        return $pdf->download('personnel-list.pdf');
    }
}

