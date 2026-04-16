<?php
namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBerita = Berita::count();
        $jumlahGaleri = Galeri::count();

        return view('admin.dashboard', compact('jumlahBerita', 'jumlahGaleri'));
    }
}
