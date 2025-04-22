@extends('layouts.main', ['activePage' => 'pengumuman.show', 'titlePage' => __('Show Pengumuman')])

@section('title', 'Show Pengumuman')

@section('content')
    <div class="row">
        <div class="col-lg-2"></div>
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $pengumuman->title }}</h3>
                </div>
                <div class="card-body">
                    <p><strong>Description:</strong> {{ $pengumuman->description }}</p>
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
    </div>
@endsection
