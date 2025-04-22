<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - SMAN 2 Balige </title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    @extends('layouts.main', ['activePage' => 'profiles.index', 'titlePage' => __('Index')])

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
                        <h3 class="card-title">Profile List</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('profiles.create') }}" class="btn btn-primary mb-3">Create Profile</a>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($profiles->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center"></td>
                                    </tr>
                                @else
                                    @foreach ($profiles as $profile)
                                        <tr>
                                            <td>{{ $profile->id }}</td>

                                            <td>{{ $profile->name }}</td>
                                            <td>{{ $profile->description }}</td>
                                            <td><img src="{{ asset('storage/' . $profile->image) }}" alt="Image"
                                                    width="100"></td>
                                            <td>
                                                <a href="{{ route('profiles.show', $profile->id) }}"
                                                    class="btn btn-success">View</a>
                                                <a href="{{ route('profiles.edit', $profile->id) }}"
                                                    class="btn btn-warning">Edit</a>
                                                <form action="{{ route('profiles.destroy', $profile->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
