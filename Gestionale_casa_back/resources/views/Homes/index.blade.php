@section('content')
    @extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione abitazione')

@section('content')

    {{-- {{ dd($homes) }} --}}
    <div class="container my-4 text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="mb-4 ">Gestione delle case</h1>
                <p class="lead">Visualizza e gestisci le tue abitazioni</p>
            </div>
            <div class="col-12">
                <p class="lead">Clicca su una abitazione per vedere i dettagli</p>
            </div>
            <div class="col-12 mb-3 d-flex justify-content-center align-items-center gap-2">
                <a class="btn btn-primary" href="/">Torna alla Home</a>
                <a href="{{ route('homes.create') }}" class="btn btn-primary">Aggiungi Nuova Abitazione</a>
            </div>
        </div>


        @if ($homes->isEmpty())
            <p>Nessuna abitazione disponibile.</p>
        @else
            <x-table :items="$homes">
                <x-slot:location>{{ 'homes' }}</x-slot>
                <x-slot:action>{{ true }}</x-slot>
            </x-table>
        @endif
    </div>

@endsection
