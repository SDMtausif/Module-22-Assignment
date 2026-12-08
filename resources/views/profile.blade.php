@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <h1 class="h3">My Profile</h1>
    <ul class="list-group col-md-6">
        <li class="list-group-item"><strong>Name:</strong> {{ $user->name }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
        <li class="list-group-item"><strong>Member since:</strong> {{ $user->created_at->format('d M Y') }}</li>
    </ul>
@endsection
