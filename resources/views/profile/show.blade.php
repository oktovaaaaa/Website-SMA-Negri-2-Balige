@extends('layouts.main', ['activePage' => 'profiles.show', 'titlePage' => __('Profile Details')])

@section('title', 'Profile Details')

@section('content')
    <div class="row">
        <div class="col-lg-2"></div>
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $profile->name }}</h3>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $profile->name }}</p>
                    <p><strong>Description:</strong> {{ $profile->description }}</p>
                    <img src="{{ asset('storage/' . $profile->image) }}" alt="Image" width="300">
                    <br><br>
                    <a href="{{ route('profiles.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
    </div>
@endsection
