<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - SMAN 2 Balige </title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    @extends('layouts.main', ['activePage' => 'pengumuman.index', 'titlePage' => __('Index')])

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
                        <h3 class="card-title">Pengumuman List</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('pengumuman.create') }}" class="btn btn-primary mb-3">Create Pengumuman</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengumumans as $pengumuman)
                                    <tr>
                                        <td>{{ $pengumuman->id }}</td>
                                        <td>{{ $pengumuman->title }}</td>
                                        <td>{{ $pengumuman->description }}</td>
                                        <td>
                                            <a href="{{ route('pengumuman.show', $pengumuman->id) }}"
                                                class="btn btn-success">View</a>
                                            <a href="{{ route('pengumuman.edit', $pengumuman->id) }}"
                                                class="btn btn-warning">Edit</a>
                                            <form action="{{ route('pengumuman.destroy', $pengumuman->id) }}" method="POST"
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
