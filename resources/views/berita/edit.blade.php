@extends('layouts.main', ['activePage' => 'berita.edit', 'titlePage' => __('Edit Berita Baru')])

@section('title', 'Daftar Berita')

@section('content')
    <div class="row">
        <div class="col-lg-2">
        </div>
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Berita</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <form action="{{ route('beritas.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="title">Judul:</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $berita->title) }}"
                                class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi:</label>
                            <textarea name="description" id="description" class="form-control" required>{{ old('description', $berita->description) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="image">Gambar:</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Gambar Sebelumnya:</label>
                            <div>
                                <img src="{{ asset('storage/' . $berita->image) }}" alt="Gambar Berita" width="100">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
