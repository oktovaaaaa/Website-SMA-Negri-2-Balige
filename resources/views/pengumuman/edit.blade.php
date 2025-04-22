@extends('layouts.main', ['activePage' => 'pengumuman.edit', 'titlePage' => __('Edit Pengumuman')])

@section('title', 'Edit Pengumuman')

@section('content')
<div class="row">
    <div class="col-lg-2"></div>
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Pengumuman</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('pengumuman.update', $pengumuman->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ $pengumuman->title }}" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" required>{{ $pengumuman->description }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
