<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - SMAN 2 Balige </title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    @extends('layouts.main', ['activePage' => 'galeries.index', 'titlePage' => __('Index')])

    @section('title', 'Index')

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
                        <h3 class="card-title">Galery List</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('galeries.create') }}" class="btn btn-primary mb-3">Create Galery</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($galeries as $galery)
                                    <tr>
                                        <td>{{ $galery->id }}</td>
                                        <td>{{ $galery->title }}</td>
                                        <td>{{ $galery->description }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $galery->image) }}" alt="Image"
                                                width="100">
                                        </td>
                                        <td>
                                            <a href="{{ route('galeries.show', $galery->id) }}"
                                                class="btn btn-success">View</a>
                                            <a href="{{ route('galeries.edit', $galery->id) }}"
                                                class="btn btn-warning">Edit</a>
                                            <form action="{{ route('galeries.destroy', $galery->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
