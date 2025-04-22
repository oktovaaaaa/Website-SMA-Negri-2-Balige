<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Simpan data ke database
        Contact::create($validatedData);

        return redirect()->back()->with('success', 'Pesan berhasil terkirim');
    }

    public function index()
    {
        $contacts = Contact::all(); // Mengambil data dari model Contact
        return view('contact.index', compact('contacts')); // Mengirimkan data ke view
    }
    
}
