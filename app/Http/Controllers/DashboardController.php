<?php

namespace App\Http\Controllers;

use App\Models\Barang;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $barangBaik = Barang::where('kondisi','Baik')->count();
        $barangRusak = Barang::where('kondisi','Rusak')->count();

        return view('dashboard', compact(
            'totalBarang',
            'barangBaik',
            'barangRusak'
        ));
    }
}
