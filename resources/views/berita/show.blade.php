@extends('layouts.main', ['activePage' => 'berita.show', 'titlePage' => __('Detail Berita')])

@section('content')
    <div class="row">
        <div class="col-lg-2">
        </div>
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $berita->title }}</h3>
                </div>
                <div class="card-body">
                    <p>{{ $berita->description }}</p>
                    <div>
                        <img src="{{ asset('storage/' . $berita->image) }}" alt="Gambar Berita" width="300">
                    </div>

                    <a href="{{ route('beritas.index') }}" class="btn btn-primary mt-3">Back</a>
                </div>
            </div>
        </div>
    </div>
@endsection
