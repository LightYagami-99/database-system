<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personnel;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalPersonnel' => Personnel::count(),
            'totalUnits' => Personnel::distinct('unit')->count('unit'),
            'recentUploads' => Personnel::whereDate('created_at', today())->count(),
            'pendingUpdates' => 0, // replace with your logic if needed
            'recentPersonnel' => Personnel::latest()->take(5)->get(),
        ]);
    }
}
