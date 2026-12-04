<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Menampilkan semua data guru
    public function index()
    {
        $guru = Guru::with('mapel')->get();

        return view('guru.index', compact('guru'));
    }

    // Menampilkan form tambah guru
    public function create()
    {
        return view('guru.create');
    }

    // Menyimpan data guru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:tbl_guru,nip',
            'nama_guru' => 'required',
            'id_mapel' => 'nullable|exists:tbl_mapel,id_mapel',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
        ]);

        Guru::create($request->all());

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan');
    }

    // Menampilkan form edit guru
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);

        return view('guru.edit', compact('guru'));
    }

    // Memperbarui data guru
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip' => 'required|unique:tbl_guru,nip,' . $id . ',id_guru',
            'nama_guru' => 'required',
            'id_mapel' => 'nullable|exists:tbl_mapel,id_mapel',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui');
    }

    // Menghapus data guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus');
    }
}
