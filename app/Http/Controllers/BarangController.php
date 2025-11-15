<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga_barang' => 'required|integer',
            'target_uang' => 'required|integer',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        // Upload foto
        if ($request->hasFile('foto')) {
            $namaFile = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_barang'), $namaFile);
            $data['foto'] = $namaFile;
        }

        $data['uang_terkumpul'] = 0;
        $data['status'] = 'belum';

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required',
            'harga_barang' => 'required|integer',
            'target_uang' => 'required|integer',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        // Upload foto baru (jika ada)
        if ($request->hasFile('foto')) {
            $namaFile = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_barang'), $namaFile);
            $data['foto'] = $namaFile;
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }

    public function updateProgress(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'uang_terkumpul' => 'required|integer'
        ]);

        $barang->uang_terkumpul = $request->uang_terkumpul;

        // Cek status tercapai
        if ($barang->uang_terkumpul >= $barang->target_uang) {
            $barang->status = 'cukup';
        } else {
            $barang->status = 'belum';
        }

        $barang->save();

        return back()->with('success', 'Progress berhasil diperbarui');
    }
}
