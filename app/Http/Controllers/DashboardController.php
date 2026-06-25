<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Seminar;
use App\Models\Peserta;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalKategori'   => Kategori::count(),
            'totalSeminar'    => Seminar::count(),
            'totalPeserta'    => Peserta::count(),
            'totalPendaftaran' => Pendaftaran::count(),
        ];

        return view('dashboard', $data);
    }
}
