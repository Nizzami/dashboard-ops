<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();

        // Menghitung agenda hari ini
        $agendaHariIni = Agenda::whereDate(
            'tanggal_mulai',
            $hariIni
        )->count();

        // Menghitung tugas yang belum selesai
        $tugasBelumSelesai = Agenda::where(
            'status',
            'Belum Dikerjakan'
        )->count();

        // Menghitung administrasi yang sedang berjalan
        $administrasiBerjalan = Agenda::where(
            'status',
            'Sedang Dikerjakan'
        )->count();

        // Mengambil 5 agenda terdekat
        $agendaTerdekat = Agenda::where('status', '!=', 'Selesai')
            ->whereNotNull('deadline')
            ->whereDate('deadline', '>=', $hariIni)
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Mengambil 5 agenda terbaru
        $agendaTerbaru = Agenda::latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'agendaHariIni' => $agendaHariIni,
            'tugasBelumSelesai' => $tugasBelumSelesai,
            'administrasiBerjalan' => $administrasiBerjalan,
            'agendaTerdekat' => $agendaTerdekat,
            'agendaTerbaru' => $agendaTerbaru,
        ]);
    }
}
