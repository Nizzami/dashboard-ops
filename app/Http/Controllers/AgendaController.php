<?php
namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::latest()->paginate(10);
        return view('agenda.index', compact('agendas'));
    }

    public function create()
    {
        return view('agenda.form', ['agenda' => new Agenda()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string',
            'tanggal_mulai' => 'nullable|date',
            'deadline' => 'nullable|date',
            'prioritas' => 'required|string',
            'status' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        Agenda::create($data);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('agenda.form', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string',
            'tanggal_mulai' => 'nullable|date',
            'deadline' => 'nullable|date',
            'prioritas' => 'required|string',
            'status' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $agenda->update($data);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function selesai(Agenda $agenda)
    {
        $agenda->update([
            'status' => 'Selesai',
        ]);

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil diselesaikan.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return redirect()->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
