@extends('layouts.main', ['activePage' => 'galery.edit', 'titlePage' => __('Edit Galery')])

@section('title', 'Edit Galery')

@section('content')
<div class="row">
<div class="col-lg-2">
    </div>      
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Galery</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('galeries.update', $galery->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ $galery->title }}" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" required>{{ $galery->description }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        <small>Current Image:</small>
                        <img src="{{ asset('storage/' . $galery->image) }}" alt="Image" width="100">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
