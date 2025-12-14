@extends('layouts.app')

@section('title', 'Profile')

@section('content')

<h2><i class="fa-solid fa-user"></i>    Profile</h2>

<div class="container">

    <div class="card p-4">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Phone:</strong> {{ $user->phone }}</p>
            <p><strong>Address:</strong> {{ $user->address }}</p>
    </div>

</div>

@endsection
