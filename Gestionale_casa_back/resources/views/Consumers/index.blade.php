@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione delle utenze domestiche')

@section('content')
    <div class="container my-4 text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="mb-4 ">Gestione utenze domestiche</h1>
                <p class="lead">Visualizza e gestisci le tue utenze domestiche</p>
            </div>
            <div class="col-12">
                <p class="lead">Clicca su una utenza per vedere i dettagli</p>
            </div>
            <div class="col-12 mb-3 d-flex justify-content-center align-items-center gap-2">
                <a class="btn btn-primary" href="/">Torna alla Home</a>
                <a href="{{ route('consumers.create') }}" class="btn btn-primary">Aggiungi Nuova Utenza</a>
            </div>
        </div>


        @if ($consumers->isEmpty())
            <p>Nessuna utenza disponibile.</p>
        @else
            <x-table :items="$consumers">
                <x-slot:location>{{ 'consumers' }}</x-slot>
                <x-slot:action>{{ true }}</x-slot>
            </x-table>
        @endif
    </div>

@endsection
