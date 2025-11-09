@extends('layouts.master')

@section('title', config('app.name', 'Laravel') . ' - Gestione Ambienti Domestici')

@section('content')
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center my-4 flex-wrap">

            <div class="col-12">
                <h1 class="my-5">Gestione Ambienti Domestici</h1>
                <p class="lead">Visualizza e gestisci i tuoi ambienti domestici</p>
            </div>

            <div class="col-12">
                <p class="lead">Clicca su un ambiente per vedere i dettagli</p>
            </div>
            <div>
                <a class="btn btn-primary" href="/">Torna alla Home</a>
                <a class="btn btn-primary" href="{{ route('home-environments.create') }}">Aggiungi un nuovo ambiente</a>
            </div>
        </div>
        {{-- <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center align-items-center">
            @foreach ($homeEnvironments as $homeEnvironment)
                <a href="{{ route('home-environments.show', $homeEnvironment) }}" class="text-decoration-none text-dark">
                    <x-cardEnv>
                        <x-slot:name>{{ $homeEnvironment->name }}</x-slot>
                        <x-slot:acronym>{{ $homeEnvironment->acronym }}</x-slot>
                        <x-slot:location>{{ $homeEnvironment->location }}</x-slot>
                    </x-cardEnv>
                </a>
            @endforeach
        </div> --}}

        <x-table :items="$homeEnvironments">
            <x-slot:location>{{ 'home-environments' }}</x-slot>
            <x-slot:action>{{ true }}</x-slot>
        </x-table>

    </div>

@endsection
