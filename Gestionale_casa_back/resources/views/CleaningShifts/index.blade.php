@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione Turni Pulizie')

@section('content')

    <div class="container">

        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12 text-center">
                <h1 class="my-5">Gestione Turni Pulizie</h1>
                <p class="lead">Visualizza e gestisci i tuoi turni di pulizie</p>
            </div>

            <div class="col-12 text-center">
                <p class="lead">Clicca su un turno per vedere i dettagli</p>
            </div>

            <div>
                <a class="btn btn-primary" href="/">Torna alla Home</a>
                <a class="btn btn-primary" href="{{ route('cleaning-shifts.create') }}">Aggiungi un nuovo turno</a>
            </div>
        </div>

        <x-table :items="$cleaningShifts">
            <x-slot:location>{{ 'cleaning-shifts' }}</x-slot>
            <x-slot:action>{{ true }}</x-slot>
        </x-table>

    </div>

@endsection
