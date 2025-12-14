@extends('layouts.app')

@section('title', 'Introduction')

@section('content')

<h2><i class="fa-solid fa-book-open"></i>    Introduction</h2>
<p> This is our Introduction</p>

<div class="row">

    <div class="col-md-1">
        <div class="card text-bg-primary mb-1">
            <div class="card-body">
                <h4>{{ $stats['users'] ?? 0 }}</h4>
                <p>Total Users</p>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card text-bg-success mb-2">
            <div class="card-body">
                <h4>{{ $stats['sales'] ?? 0 }}</h4>
                <p>Total Users</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h4>{{ $stats['messages'] ?? 0 }}</h4>
                <p>New Messages</p>
            </div>
        </div>
    </div>

    <style>
        .mb-1{
            position: fixed;
            left: 20%;
            transform: translateX(-50%);
            width: 10%;
        }
    </style>
    <style>
        .mb-2{
            position: fixed;
            left: 32%;
            transform: translateX(-50%);
            width: 10%;
        }
    </style>
    <style>
        .mb-3{
            position: fixed;
            left: 44%;
            transform: translateX(-50%);
            width: 10%;
        }
    </style>

</div>

@endsection
