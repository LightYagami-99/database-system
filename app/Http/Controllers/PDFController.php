<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function export()
    {
        $data = ['title' => 'Personnel Report Example'];
        $pdf = Pdf::loadView('pdf.report', $data);
        return $pdf->download('personnel-report.pdf');
    }
}
