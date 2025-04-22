<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - SMAN 2 Balige </title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    @extends('layouts.main', ['activePage' => 'berita.index', 'titlePage' => __('Daftar Berita')])

    @section('content')
        @if (session('success'))
            <div class="col-md-8 offset-md-2">
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Berita List</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('beritas.create') }}" class="btn btn-primary mb-3">Create Berita</a>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Gambar</th>
                                    <th>Action</th> <!-- Kolom untuk tombol aksi -->
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($beritas as $berita)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $berita->title }}</td>
                                        <td>{{ $berita->description }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $berita->image) }}" alt="Gambar Berita"
                                                width="100">
                                        </td>
                                        <td>
                                            <!-- Tombol Show -->
                                            <a href="{{ route('beritas.show', $berita->id) }}"
                                                class="btn btn-success btn-sm">View</a>

                                            <!-- Tombol Edit -->
                                            <a href="{{ route('beritas.edit', $berita->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>

                                            <!-- Tombol Delete -->
                                            <form action="{{ route('beritas.destroy', $berita->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
