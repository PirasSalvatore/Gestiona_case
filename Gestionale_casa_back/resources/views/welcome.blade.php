@extends('layouts.app')

@section('title', config('app.name', 'Laravel'))

@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="my-5">Benvenuto in {{ config('app.name', 'Laravel') }}</h1>
                <p class="lead">Gestione Domestica</p>
            </div>

            <div class="col-12">
                <p class="lead">Inizia a gestire comodamente la tua casa senza sforzi!</p>
            </div>

            <div>
                <a class="btn btn-primary" href="{{ route('homes.index') }}">Gestisci le tue abitazioni</a>
                <a class="btn btn-primary" href="{{ route('home-environments.index') }}">Gestisci i tuoi ambienti</a>
                <a class="btn btn-primary" href="{{ route('cleaning-shifts.index') }}">Gestisci i tuoi turni di pulizia</a>
                <a class="btn btn-primary" href="{{ route('products.index') }}">Gestisci i tuoi prodotti</a>
                <a class="btn btn-primary" href="{{ route('common-expenses.index') }}">Gestisci le tue spese comuni</a>
                <a class="btn btn-primary" href="{{ route('consumers.index') }}">Gestisci le tue utenze domestiche</a>
            </div>


        @endsection
