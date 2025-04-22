<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::all(); // Ambil semua data profil
        return view('profile.index', compact('profiles')); // Kirim data ke view
    }

    public function create()
    {
        return view('profile.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([

            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan data
        $profile = new Profile();

        $profile->name = $request->name;
        $profile->description = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('profiles', 'public');
            $profile->image = $path;
        }

        $profile->save();

        return redirect()->route('profiles.index')->with('success', 'Profile berhasil ditambahkan!');
    }


    public function show($id)
    {
        $profile = Profile::findOrFail($id);
        return view('profile.show', compact('profile'));
    }

    public function edit($id)
    {
        $profile = Profile::findOrFail($id);
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $profile->image;
        if ($request->hasFile('image')) {
            if (Storage::exists('public/' . $profile->image)) {
                Storage::delete('public/' . $profile->image);
            }
            $path = $request->file('image')->store('profile', 'public');
        }

        $profile->update([

            'name' => $request->name,
            'description' => $request->description,
            'image' => $path,
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile berhasil diperbaharui!');
    }

    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        if (Storage::exists('public/' . $profile->image)) {
            Storage::delete('public/' . $profile->image);
        }

        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'Profile berhasil dihapus!');
    }

    public function showAll()
    {
        $profiles = Profile::all();
        return view('profile', compact('profiles'));
    }
}
