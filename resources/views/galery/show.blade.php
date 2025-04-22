@extends('layouts.main', ['activePage' => 'galery.show', 'titlePage' => __('Show Galery')])

@section('title', 'Show Galery')

@section('content')
<div class="row">
<div class="col-lg-2">
    </div>
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Galery Details</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <td>{{ $galery->id }}</td>
                    </tr>
                    <tr>
                        <th>Title</th>
                        <td>{{ $galery->title }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{{ $galery->description }}</td>
                    </tr>
                    <tr>
                        <th>Image</th>
                        <td>
                            <img src="{{ asset('storage/' . $galery->image) }}" alt="Image" width="200">
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
