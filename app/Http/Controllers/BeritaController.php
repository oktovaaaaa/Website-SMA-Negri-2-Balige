<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    // Menampilkan semua berita
    public function index()
    {
        $beritas = Berita::all();
        return view('berita.index', compact('beritas'));
    }

    // Menampilkan form untuk menambahkan berita baru
    public function create()
    {
        return view('berita.create');
    }

    // Menyimpan berita baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $request->file('image')->store('berita', 'public');

        Berita::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
        ]);

        return redirect()->route('beritas.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    // Menampilkan detail berita tertentu
    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.show', compact('berita'));
    }

    // Menampilkan form edit untuk berita tertentu
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.edit', compact('berita'));
    }

    // Memperbarui berita yang ada
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if (Storage::exists('public/' . $berita->image)) {
                Storage::delete('public/' . $berita->image);
            }
            $path = $request->file('image')->store('berita', 'public');
            $berita->image = $path;
        }

        $berita->update($request->only(['title', 'description', 'image']));

        return redirect()->route('beritas.index')->with('success', 'Berita berhasil diperbarui!');
    }

    // Menghapus berita
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if (Storage::exists('public/' . $berita->image)) {
            Storage::delete('public/' . $berita->image);
        }

        $berita->delete();

        return redirect()->route('beritas.index')->with('success', 'Berita berhasil dihapus!');
    }

    // Add this method to pass all beritas to the berita view
    public function showAll()
    {
        $beritas = Berita::all();
        return view('berita', compact('beritas'));
    }
}