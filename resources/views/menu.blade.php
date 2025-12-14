@extends('layouts.app')

@section('title', 'Menu')

@section('content')

<h2><i class="fa-solid fa-utensils"></i>    Menu</h2>

<form>

    <div class="col-mb-1">
        <label class="form-label">Today's Special</title>
        <input type="text" class="form-control">
    </div>
    <div class="col-mb-2">
        <label class="form-label">Normal Menu</title>
        <input type="text" class="form-control">
    </div>
    <div class="col-mb-3">
        <label class="form-label">Your Order</title>
        <input type="text" class="form-control">
    </div>
    <div class="col-mb-4">
        <label class="form-label">Total Cost</title>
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
    <style>
        .mb-3{
            position: fixed;
            left: 20%;
            transform: translateX(-50%);
            width: 10%;
        }
    </style>
    <style>
        .mb-4{
            position: fixed;
            left: 20%;
            transform: translateX(-50%);
            width: 10%;
        }
    </style>

</form>

@endsection
