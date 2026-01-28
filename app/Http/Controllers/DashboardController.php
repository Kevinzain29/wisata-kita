<?php

namespace App\Http\Controllers;
use App\Models\Category;

use App\Models\Wisata;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWisata = Wisata::count();

        // ambil jumlah wisata per kategori
        $wisataPerKategori = Category::withCount('wisatas')->get();

        return view('admin.dashboard', compact(
            'totalWisata',
            'wisataPerKategori'
        ));
    }
}
