@extends('layouts.main', ['activePage' => 'pengumuman.create', 'titlePage' => __('Create Pengumuman')])

@section('title', 'Daftar Berita')

@section('content'))
<div class="row">
    <div class="col-lg-2"></div>
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Create Pengumuman</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('pengumuman.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
