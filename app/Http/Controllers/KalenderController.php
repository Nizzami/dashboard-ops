<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));

        try {
            $tanggal = Carbon::createFromFormat('!Y-m', $bulan);
        } catch (\Exception $e) {
            $tanggal = Carbon::now()->startOfMonth();
            $bulan = $tanggal->format('Y-m');
        }

        $awalBulan = $tanggal->copy()->startOfMonth();
        $akhirBulan = $tanggal->copy()->endOfMonth();

        $agenda = Agenda::whereDate('tanggal_mulai', '>=', $awalBulan)
            ->whereDate('tanggal_mulai', '<=', $akhirBulan)
            ->orderBy('tanggal_mulai')
            ->get();

        return view('kalender.index', [
            'tanggal' => $tanggal,
            'agenda' => $agenda,
            'bulan' => $bulan,
        ]);
    }
}
