@extends('layouts.app')

@section('title', 'Setting')

@section('content')

<h2><i class="fa-solid fa-gear"></i>    Setting</h2>

<form>

    <div class="col-mb-1">
        <label class="form-label">Your Name</title>
        <input type="text" class="form-control">
    </div>
    <div class="col-mb-2">
        <label class="form-label">Your Message</title>
        <input type="text" class="form-control">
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
            left: 20%;
            transform: translateX(-50%);
            width: 10%;
        }
    </style>

</form>

@endsection
