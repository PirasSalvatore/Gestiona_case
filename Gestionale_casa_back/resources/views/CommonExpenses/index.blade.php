@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione Spese Comuni')

@section('content')
    {{--  @dd($commonExpenses) --}}
    <div class="container my-4 text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="mb-4 ">Gestione spesa comune</h1>
                <p class="lead">Visualizza e gestisci le tue spese comuni</p>
            </div>
            <div class="col-12">
                <p class="lead">Clicca su una spesa per vedere i dettagli</p>
            </div>
            <div class="col-12 mb-3 d-flex justify-content-center align-items-center gap-2">
                <a class="btn btn-primary" href="/">Torna alla Home</a>
                <a href="{{ route('common-expenses.create') }}" class="btn btn-primary">Aggiungi Nuova Spesa Comune</a>
            </div>
        </div>


        @if ($commonExpenses->isEmpty())
            <p>Nessuna spesa comune disponibile.</p>
        @else
            <x-table :items="$commonExpenses">
                <x-slot:location>{{ 'common-expenses' }}</x-slot>
                <x-slot:action>{{ true }}</x-slot>
            </x-table>
        @endif
    </div>

@endsection
