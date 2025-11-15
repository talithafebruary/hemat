<?php

namespace App\Http\Controllers;

use App\Models\Diary;
use Illuminate\Http\Request;

class DiaryController extends Controller
{
    public function index()
    {
        $diary = Diary::orderBy('waktu', 'desc')->get();
        return view('diary.index', compact('diary'));
    }

    public function create()
    {
        return view('diary.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required',
            'isi' => 'required'
        ]);

        Diary::create([
            'mood' => $request->mood,
            'isi' => $request->isi,
            'waktu' => now() // waktu otomatis
        ]);

        return redirect()->route('diary.index')->with('success', 'Diary berhasil ditulis');
    }

    public function edit($id)
    {
        $diary = Diary::findOrFail($id);
        return view('diary.edit', compact('diary'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'mood' => 'required',
            'isi' => 'required'
        ]);

        $diary = Diary::findOrFail($id);

        $diary->update([
            'mood' => $request->mood,
            'isi' => $request->isi
        ]);

        return redirect()->route('diary.index')->with('success', 'Diary berhasil diupdate');
    }

    public function destroy($id)
    {
        $diary = Diary::findOrFail($id);
        $diary->delete();

        return redirect()->route('diary.index')->with('success', 'Diary berhasil dihapus');
    }
}
