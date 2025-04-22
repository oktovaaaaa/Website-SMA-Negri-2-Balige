<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleryController extends Controller
{
    public function index()
    {
        $galeries = Galery::all();
        return view('galery.index', compact('galeries'));
    }

    public function create()
    {
        return view('galery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $request->file('image')->store('galery', 'public');

        Galery::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
        ]);

        return redirect()->route('galery.index')->with('success', 'Galery berhasil ditambahkan!');
    }

    public function show($id)
    {
        $galery = Galery::findOrFail($id);
        return view('galery.show', compact('galery'));
    }

    public function edit($id)
    {
        $galery = Galery::findOrFail($id);
        return view('galery.edit', compact('galery'));
    }

    public function update(Request $request, $id)
    {
        $galery = Galery::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $galery->image;
        if ($request->hasFile('image')) {
            if (Storage::exists('public/' . $galery->image)) {
                Storage::delete('public/' . $galery->image);
            }
            $path = $request->file('image')->store('galery', 'public');
        }

        $galery->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
        ]);

        return redirect()->route('galery.index')->with('success', 'Galery berhasil diperbaharui!');
    }

    public function destroy($id)
    {
        $galery = Galery::findOrFail($id);

        if (Storage::exists('public/' . $galery->image)) {
            Storage::delete('public/' . $galery->image);
        }

        $galery->delete();

        return redirect()->route('galery.index')->with('success', 'Galery berhasil dihapus!');
    }

    public function showAll()
    {
        $galeries = Galery::all();
        return view('galery', compact('galeries'));
    }
}
