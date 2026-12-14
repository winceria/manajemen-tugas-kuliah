<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    // Menampilkan daftar tugas
    public function index()
    {
        $tugas = Tugas::latest()->get();

        return view('tugas.index', compact('tugas'));
    }

    // Menampilkan form tambah tugas
    public function create()
    {
        return view('tugas.create');
    }

    // Menyimpan tugas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_tugas' => 'required',
            'mata_kuliah' => 'required',
            'deskripsi' => 'nullable',
            'deadline' => 'required|date',
            'status' => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai'
        ]);

        Tugas::create($request->all());

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    // Menampilkan form edit tugas
    public function edit(Tugas $tuga)
    {
        $tugas = $tuga;

        return view('tugas.edit', compact('tugas'));
    }

    // Memperbarui tugas
    public function update(Request $request, Tugas $tuga)
    {
        $request->validate([
            'nama_tugas' => 'required',
            'mata_kuliah' => 'required',
            'deskripsi' => 'nullable',
            'deadline' => 'required|date',
            'status' => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai'
        ]);

        $tuga->update($request->all());

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    // Menghapus tugas
    public function destroy(Tugas $tuga)
    {
        $tuga->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
